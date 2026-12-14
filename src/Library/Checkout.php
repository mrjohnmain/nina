<?php

namespace MrJohnMain\Nina\Library;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use MrJohnMain\Nina\Exceptions\CheckoutException;
use MrJohnMain\Nina\Events\Order as Events;
use MrJohnMain\Nina\Localisation\Currency;
use MrJohnMain\Nina\Models\Basket as BasketModel;
use MrJohnMain\Nina\Models\Order;
use MrJohnMain\Nina\Models\Payment;
use MrJohnMain\Nina\Models\Product;
use MrJohnMain\Nina\Models\ProductCombination;
use MrJohnMain\Nina\Models\ProductOption;
use MrJohnMain\Nina\Models\Voucher;

/**
 * Turns a basket into an order, and follows it through being paid for, shipped, cancelled and
 * refunded. The returning customer, Stripe's webhook and nina:reconcile-orders can all report
 * the same payment, in any order, so everything here is safe to repeat.
 *
 * A site can bind its own class in place of this one, or listen for the events in Events\Order.
 *
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Checkout {

    protected const PAYMENT_SUFFIX_LENGTH = 6;

    public function __construct(protected StripePayments $stripe) {
    }

    /**
     * Where orders can be sent
     * @return array ISO code => name
     */
    public static function countries() {
        return config('nina.commerce.countries') ?: ['GB' => 'United Kingdom'];
    }

    /**
     * How orders can be sent
     * @param string [$country=null] ISO code of where to, or null for anywhere
     * @param \MrJohnMain\Nina\Models\Basket [$basket=null] What is being sent, which a method's not-with can rule it out for
     * @return array Those in nina.commerce.delivery that go there, and can take everything in the basket
     */
    public static function deliveryMethods($country = null, $basket = null) {
        $items = $basket ? $basket->items : collect();

        return array_filter(config('nina.commerce.delivery'), fn($method) =>
            (!$country || empty($method['countries']) || in_array($country, $method['countries']))
            && (empty($method['not-with']) || !$items->contains(fn($item) => $item->product?->getParameterValue($method['not-with']))));
    }

    /**
     * Create an order from a basket, holding its stock. The basket stays until it is paid for
     * @param \MrJohnMain\Nina\Models\Basket $basket Basket
     * @param array $details Columns for the order, such as name, email and the addresses. Any parameters are kept beside it
     * @param string [$delivery_method=null] A key of nina.commerce.delivery
     * @return \MrJohnMain\Nina\Models\Order
     * @throws CheckoutException if it cannot be bought
     */
    public function place(BasketModel $basket, array $details, $delivery_method = null) {
        if($basket->order && !$this->abandon($basket->order)) {
            throw new CheckoutException('Your order has already gone through, so there is nothing more to pay.');
        }

        return DB::transaction(function() use ($basket, $details, $delivery_method) {
            $basket = BasketModel::open()->whereKey($basket->id)->lockForUpdate()->first();

            if(!$basket || $basket->order_id) {
                throw new CheckoutException('Your order is already being processed.');
            }

            $items = $basket->items()->with('product', 'options')->get();
            $problem = $items->isEmpty() ? 'Your basket is empty.' : ($items->pluck('problem')->filter()->first() ?: $basket->voucher_problem);

            if($problem) {
                throw new CheckoutException($problem);
            }

            $method = config('nina.commerce.delivery.' . $delivery_method);
            $totals = $basket->setRelation('items', $items)->totals($delivery_method);
            $currency = $totals->currency;

            $parameters = \Illuminate\Support\Arr::pull($details, 'parameters', []);

            $order = Order::create(array_merge($details, [
                'user_id' => $basket->user_id,
                'currency_id' => $currency->id,
                'exchange_rate' => $currency->rate,
                'voucher_id' => $basket->voucher_id,
                'delivery_method' => $method['name'] ?? null,
                'subtotal' => Currency::fromMinor($totals->subtotal, $currency),
                'discount' => Currency::fromMinor($totals->discount, $currency),
                'delivery' => Currency::fromMinor($totals->delivery, $currency),
                'vat' => Currency::fromMinor($totals->vat, $currency),
                'cost' => Currency::fromMinor($totals->total, $currency),
                'stock_held' => (bool) config('nina.commerce.track-stock'),
            ]));

            foreach($items as $item) {
                $line = $totals->lines[$item->id];

                $sold = $order->items()->create([
                    'product_id' => $item->product_id,
                    'shop_id' => $item->product->shop_id,
                    'product_combination_id' => $item->product->combines($item->options) ? $item->product->combinationOf($item->options)?->id : null,
                    'currency_id' => $currency->id,
                    'exchange_rate' => $currency->rate,
                    'vat_rate_id' => $item->product->vat_rate_id,
                    'name' => $item->name,
                    'quantity' => $item->quantity,
                    'cost' => Currency::fromMinor($line['unit'], $currency),
                    'discount' => Currency::fromMinor($line['discount'], $currency),
                    'vat_rate' => $line['rate'],
                    'vat' => Currency::fromMinor($line['vat'], $currency),
                ]);

                $sold->options()->attach($item->options->pluck('id'));
            }

            foreach($parameters as $key => $value) {
                $order->setParameter($key, $value);
            }

            $this->holdStock($order);
            $this->useVoucher($basket->voucher);

            if($totals->total > 0) {
                $order->payments()->create([
                    'user_id' => $order->user_id,
                    'currency_id' => $currency->id,
                    'exchange_rate' => $currency->rate,
                    'reference' => $order->reference . '-' . strtoupper(\Str::random(self::PAYMENT_SUFFIX_LENGTH)),
                    'cost' => $order->cost,
                    'provider' => StripePayments::PROVIDER,
                ]);
            }

            $basket->update(['order_id' => $order->id]);

            return $order;
        });
    }

    /**
     * Start paying for an order that has just been placed
     * @param \MrJohnMain\Nina\Models\Order $order Order
     * @return string Address to send them to, which is the order itself if there is nothing to pay
     * @throws CheckoutException if it cannot be paid for, in which case the order is cancelled
     */
    public function pay(Order $order) {
        $payment = $order->payments()->first();

        if(!$payment) {
            $this->settle($order);

            return $order->url;
        }

        try {
            $session = $this->stripe->start(
                $payment,
                URL::signedRoute('checkout.complete', $order->reference),
                URL::signedRoute('checkout.cancel', $order->reference)
            );
        }
        catch(CheckoutException $exception) {
            $this->release($order);

            throw $exception;
        }

        // Checking out again in the meantime cancels this order, and then nobody must be able to pay for it
        $wanted = DB::transaction(function() use ($order, $payment, $session) {
            $wanted = !$this->lock($order)->cancelled_at;
            $payment->update(['provider_session' => $session->id]);

            return $wanted;
        });

        if(!$wanted) {
            $this->stripe->stop($payment);

            throw new CheckoutException('Your order is already being processed.');
        }

        return $session->url;
    }

    /**
     * Ask Stripe how an order's payments are getting on, in case it has not told us
     * @param \MrJohnMain\Nina\Models\Order $order Order
     * @return void
     * @throws CheckoutException if Stripe cannot be reached
     */
    public function sync(Order $order) {
        foreach($order->payments()->awaitingStripe()->get() as $payment) {
            $this->apply($payment, $this->stripe->session($payment));
        }
    }

    /**
     * Act on what Stripe says about a payment
     * @param \MrJohnMain\Nina\Models\Payment $payment Payment
     * @param object $session Stripe's checkout session
     * @return void
     */
    public function apply(Payment $payment, $session) {
        if($session->payment_status === 'paid') {
            $this->settle($payment->order, $payment, $session->payment_intent);
        }
        // Finished, but paid through something slow, such as a bank debit
        elseif($session->status === 'complete') {
            $this->process($payment->order);
        }
        elseif($session->status === 'expired') {
            $this->release($payment->order);
        }
    }

    /**
     * A slow payment has failed after the customer finished
     * @param \MrJohnMain\Nina\Models\Payment $payment Payment
     * @return void
     */
    public function fail(Payment $payment) {
        if(!$payment->charged_at && $this->release($payment->order)) {
            $this->announce($order = $payment->order->fresh(), 'cancelled', new Events\Cancelled($order));
        }
    }

    /**
     * Record that an order has been paid for, and tell everyone
     * @param \MrJohnMain\Nina\Models\Order $order Order
     * @param \MrJohnMain\Nina\Models\Payment [$payment=null] What paid for it, if anything needed to
     * @param string [$reference=null] Stripe's reference for the payment
     * @return boolean Whether it was not already paid for
     */
    public function settle(Order $order, ?Payment $payment = null, $reference = null) {
        $settled = DB::transaction(function() use ($order, $payment, $reference) {
            $locked = $this->lock($order);

            if($payment && !$payment->fresh()->charged_at) {
                $payment->update(['charged_at' => now(), 'provider_reference' => $reference]);
            }

            if($locked->charged_at) {
                return false;
            }

            $locked->update(['charged_at' => now()]);
            $this->markOrdered($locked);

            return true;
        });

        $order->refresh();

        if($settled && $order->cancelled_at) {
            report(new CheckoutException('Order ' . $order->reference . ' was paid for after it was cancelled, so needs to be refunded.'));
        }
        elseif($settled) {
            $this->announce($order, 'confirmation', new Events\Paid($order));
            \MrJohnMain\Nina\Helpers\User::notifiables()->each(fn($admin) => $this->tell($admin, 'admin', $order));
        }

        return $settled;
    }

    /**
     * Record that an order was paid for some other way, such as in person
     * @param \MrJohnMain\Nina\Models\Order $order Order
     * @return void
     * @throws CheckoutException if it cannot be
     */
    public function charge(Order $order) {
        if($order->cancelled_at || $order->charged_at) {
            throw new CheckoutException('This order has already been ' . ($order->cancelled_at ? 'cancelled' : 'paid for'));
        }

        if($order->payments()->awaitingStripe()->exists()) {
            throw new CheckoutException('The customer may still be paying for this order through Stripe');
        }

        $this->settle($order);
    }

    /**
     * Record that an order has been sent
     * @param \MrJohnMain\Nina\Models\Order $order Order
     * @return void
     * @throws CheckoutException if it cannot be
     */
    public function ship(Order $order) {
        DB::transaction(function() use ($order) {
            $locked = $this->lock($order);

            if($locked->cancelled_at || $locked->shipped_at) {
                throw new CheckoutException('This order has already been ' . ($locked->cancelled_at ? 'cancelled' : 'shipped'));
            }

            if($locked->payments()->awaitingStripe()->exists()) {
                throw new CheckoutException('This order has not been paid for yet');
            }

            $locked->update(['shipped_at' => now()]);
        });

        $this->announce($order->refresh(), 'shipped', new Events\Shipped($order));
    }

    /**
     * Cancel an order, returning what was paid and putting its stock back
     * @param \MrJohnMain\Nina\Models\Order $order Order
     * @return void
     * @throws CheckoutException if it cannot be, or the money could not be returned
     */
    public function cancel(Order $order) {
        if($order->cancelled_at || $order->shipped_at) {
            throw new CheckoutException('This order has already been ' . ($order->cancelled_at ? 'cancelled' : 'shipped'));
        }

        $was_ordered = $order->ordered_at;

        if(!$order->charged_at && !$this->abandon($order) && !$order->refresh()->charged_at) {
            throw new CheckoutException('The customer\'s payment is still being processed, so this order cannot be cancelled until it finishes');
        }

        foreach($order->payments()->charged()->whereNull('refunded_at')->get() as $payment) {
            $this->refund($payment, null, false);
        }

        $this->release($order);

        if($was_ordered || $order->refresh()->charged_at) {
            $this->announce($order, 'cancelled', new Events\Cancelled($order));
        }
    }

    /**
     * Give up on an order that has not been paid for
     * @param \MrJohnMain\Nina\Models\Order $order Order
     * @return boolean Whether it is now cancelled, rather than it being too late
     * @throws CheckoutException if Stripe cannot be reached
     */
    public function abandon(Order $order) {
        foreach($order->payments()->awaitingStripe()->get() as $payment) {
            $this->apply($payment, $this->stripe->stop($payment));
        }

        DB::transaction(function() use ($order) {
            if(!$this->lock($order)->charged_at && !$order->payments()->awaitingStripe()->exists()) {
                $this->release($order);
            }
        });

        return (bool) $order->refresh()->cancelled_at;
    }

    /**
     * Return some or all of a payment
     * @param \MrJohnMain\Nina\Models\Payment $payment Payment
     * @param float|string [$amount=null] How much, or null for all that is left
     * @param boolean [$tell=true] Whether to email the customer
     * @return void
     * @throws CheckoutException if it cannot be
     */
    public function refund(Payment $payment, $amount = null, $tell = true) {
        $refunded = DB::transaction(function() use ($payment, $amount) {
            $locked = Payment::whereKey($payment->id)->lockForUpdate()->first();

            if(!$locked->charged_at || $locked->refunded_at) {
                throw new CheckoutException('Only a payment that has been taken, and not already refunded, can be refunded');
            }

            $left = $locked->minor($locked->cost) - $locked->minor($locked->refunded);
            $minor = $amount === null ? $left : $locked->minor($amount);

            if($minor > $left || ($amount !== null && $minor <= 0)) {
                throw new CheckoutException('The most that can be refunded is ' . Currency::display(Currency::fromMinor($left, $locked->currency), $locked->currency));
            }

            if($locked->provider === StripePayments::PROVIDER && $minor > 0) {
                $this->stripe->refund($locked, $minor);
            }

            return $locked->recordRefund($locked->minor($locked->refunded) + $minor);
        });

        $payment->refresh();

        if($tell) {
            $this->announceRefund($payment, $refunded);
        }
    }

    /**
     * Record a refund that Stripe says has been made, perhaps from its dashboard
     * @param \MrJohnMain\Nina\Models\Payment $payment Payment
     * @param integer $total How much has been returned altogether, in the currency's smallest unit
     * @return void
     */
    public function recordRefund(Payment $payment, $total) {
        // One made here has already been recorded by the time this lock is free, so is not announced twice
        $new = DB::transaction(fn() => Payment::whereKey($payment->id)->lockForUpdate()->first()->recordRefund($total));

        $this->announceRefund($payment->refresh(), $new);
    }

    protected function announceRefund(Payment $payment, $minor) {
        if($minor > 0 && $payment->order) {
            $amount = Currency::fromMinor($minor, $payment->currency);

            $this->announce($payment->order, 'refunded', new Events\Refunded($payment->order, $amount), $amount);
        }
    }

    /** They have finished, but the money will take days to arrive, so would otherwise hear nothing */
    protected function process(Order $order) {
        $new = DB::transaction(function() use ($order) {
            $locked = $this->lock($order);
            $new = !$locked->ordered_at && !$locked->cancelled_at;
            $this->markOrdered($locked);

            return $new;
        });

        if($new) {
            $this->announce($order->refresh(), 'processing', new Events\Processing($order));
        }
    }

    protected function lock(Order $order) {
        return Order::whereKey($order->id)->lockForUpdate()->first();
    }

    protected function markOrdered(Order $order) {
        $order->update(['ordered_at' => $order->ordered_at ?: now()]);

        BasketModel::open()->where('order_id', $order->id)->update(['ordered_at' => now()]);
    }

    /**
     * Cancel an order, letting go of everything it held
     * @return boolean Whether it was not already cancelled
     */
    protected function release(Order $order) {
        return DB::transaction(function() use ($order) {
            $order = $this->lock($order);

            if($order->cancelled_at) {
                return false;
            }

            if($order->stock_held) {
                foreach($this->stock($order) as [$query, $quantity]) {
                    $query->increment('quantity', $quantity);
                }
            }

            if($order->voucher_id) {
                Voucher::whereKey($order->voucher_id)->where('uses', '>', 0)->decrement('uses');
            }

            BasketModel::open()->where('order_id', $order->id)->update(['order_id' => null]);

            return $order->update(['cancelled_at' => now(), 'stock_held' => false]);
        });
    }

    protected function holdStock(Order $order) {
        if(!$order->stock_held) {
            return;
        }

        foreach($this->stock($order) as [$query, $quantity, $name]) {
            // Checked and taken in one query, so that two people cannot both have the last one
            if(!$query->where('quantity', '>=', $quantity)->decrement('quantity', $quantity)) {
                throw new CheckoutException($name . ' has just sold out.');
            }
        }
    }

    /**
     * Everything an order takes from stock, as its lines were sold, whatever has changed since
     * @return array Each with a query for its record, how many, and its name
     */
    protected function stock(Order $order) {
        $stock = [];

        foreach($order->items()->with('options')->get() as $item) {
            foreach($this->stockRecords($item) as $key => $query) {
                $stock[$key] = [$query, ($stock[$key][1] ?? 0) + $item->quantity, $item->name];
            }
        }

        // In a fixed sequence, so that two orders for the same things cannot each wait for the other
        ksort($stock);

        return $stock;
    }

    /** Its combination, or each of its options, or the product if it has none */
    protected function stockRecords($item) {
        if($item->product_combination_id) {
            return ['combination-' . $item->product_combination_id => ProductCombination::whereKey($item->product_combination_id)];
        }

        if($item->options->isEmpty()) {
            return ['product-' . $item->product_id => Product::withTrashed()->whereKey($item->product_id)];
        }

        return $item->options->mapWithKeys(fn($option) => ['option-' . $option->id => ProductOption::withTrashed()->whereKey($option->id)])->all();
    }

    protected function useVoucher(?Voucher $voucher) {
        if(!$voucher) {
            return;
        }

        $used = Voucher::whereKey($voucher->id)
                    ->where(fn($query) => $query->where('max_uses', 0)->orWhereColumn('uses', '<', 'max_uses'))
                    ->increment('uses', 1, ['used_at' => now()]);

        if(!$used) {
            throw new CheckoutException('That voucher has just been used for the last time.');
        }
    }

    /** Tell the customer, then anything the site has listening */
    protected function announce(Order $order, $notification, $event, ...$details) {
        $this->tell($order, $notification, $order, ...$details);

        $this->safely(fn() => event($event));
    }

    protected function tell($notifiable, $notification, ...$details) {
        // Set to null by a site that does not want it
        if($class = config('nina.commerce.notifications.' . $notification)) {
            $this->safely(fn() => $notifiable->notify(new $class(...$details)));
        }
    }

    /** The money has moved by now, so a mail outage must not make it look as if it has not */
    protected function safely(callable $action) {
        try {
            $action();
        }
        catch(\Throwable $exception) {
            report($exception);
        }
    }
}
