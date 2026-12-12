<?php

namespace MrJohnMain\Nina\Library;

use Laravel\Cashier\Cashier;
use MrJohnMain\Nina\Exceptions\CheckoutException;
use Stripe\Exception\ApiErrorException;
use Stripe\Exception\InvalidRequestException;

/**
 * Every call to Stripe for taking and returning an order's money. People pay on a page hosted
 * by Stripe, so card details never reach the site. For subscriptions, see Billing.
 *
 * Everything goes to one Stripe account, which is only decided in client(). A site can bind its
 * own class in place of this one.
 *
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class StripePayments {

    public const PROVIDER = 'stripe';

    /** Stripe refuses less than 30 minutes or more than a day, measured when the request arrives */
    protected const SHORTEST_MINUTES = 31;
    protected const LONGEST_MINUTES = 1439;

    /**
     * Whether Stripe has been set up. Without the webhook secret, anyone could forge a
     * webhook saying that they had paid
     * @return boolean
     */
    public function available() {
        return filled(config('cashier.secret')) && filled(config('cashier.webhook.secret'));
    }

    /**
     * Start paying on a page hosted by Stripe
     * @param \MrJohnMain\Nina\Models\Payment $payment Payment
     * @param string $success_url Where to go after paying
     * @param string $cancel_url Where to go to give up
     * @return \Stripe\Checkout\Session
     * @throws CheckoutException if Stripe refuses or cannot be reached
     */
    public function start($payment, $success_url, $cancel_url) {
        return $this->attempt($payment, function($stripe) use ($payment, $success_url, $cancel_url) {
            $order = $payment->order;
            $currency = strtolower($payment->currency->code);
            $line = fn($name, $amount, $quantity = 1) => [
                'quantity' => $quantity,
                'price_data' => ['currency' => $currency, 'unit_amount' => $amount, 'product_data' => ['name' => $name]],
            ];

            $lines = $order->items->map(fn($item) => $line($item->name, $payment->minor($item->cost), $item->quantity))->values()->all();

            if($order->delivery > 0) {
                $lines[] = $line($order->delivery_method, $payment->minor($order->delivery));
            }

            $about = ['order' => $order->reference, 'payment' => $payment->reference];
            $session = [
                'mode' => 'payment',
                'client_reference_id' => $order->reference,
                'customer_email' => $order->email,
                'line_items' => $lines,
                'metadata' => $about,
                'payment_intent_data' => ['description' => 'Order ' . $order->reference, 'metadata' => $about],
                'success_url' => $success_url,
                'cancel_url' => $cancel_url,
                'expires_at' => now()->addMinutes(min(max((int) config('nina.commerce.payment-minutes'), self::SHORTEST_MINUTES), self::LONGEST_MINUTES))->timestamp,
            ];

            // Stripe has no negative lines, so a discount has to be a coupon made for this order
            if($order->discount > 0) {
                $coupon = $stripe->coupons->create([
                    'amount_off' => $payment->minor($order->discount),
                    'currency' => $currency,
                    'duration' => 'once',
                    'max_redemptions' => 1,
                    'name' => 'Discount',
                ], ['idempotency_key' => $payment->reference . '-coupon']);

                $session['discounts'] = [['coupon' => $coupon->id]];
            }

            return $stripe->checkout->sessions->create($session, ['idempotency_key' => $payment->reference]);
        });
    }

    /**
     * How a payment is getting on
     * @param \MrJohnMain\Nina\Models\Payment $payment Payment
     * @return \Stripe\Checkout\Session
     * @throws CheckoutException if Stripe cannot be reached
     */
    public function session($payment) {
        return $this->attempt($payment, fn($stripe) => $stripe->checkout->sessions->retrieve($payment->provider_session));
    }

    /**
     * Stop a payment from being made
     * @param \MrJohnMain\Nina\Models\Payment $payment Payment
     * @return \Stripe\Checkout\Session The session, which is still open or complete if it was too late
     * @throws CheckoutException if Stripe cannot be reached
     */
    public function stop($payment) {
        return $this->attempt($payment, function($stripe) use ($payment) {
            try {
                return $stripe->checkout->sessions->expire($payment->provider_session);
            }
            catch(InvalidRequestException) {
                // Only an open session can be expired, so this one has been paid or has already expired
                return $stripe->checkout->sessions->retrieve($payment->provider_session);
            }
        });
    }

    /**
     * Return money
     * @param \MrJohnMain\Nina\Models\Payment $payment Payment
     * @param integer $amount How much, in the currency's smallest unit
     * @return void
     * @throws CheckoutException if Stripe refuses or cannot be reached
     */
    public function refund($payment, $amount) {
        // What was refunded before is part of the key, so a repeat is ignored but a second refund is not
        $key = implode('-', [$payment->reference, 'refund', $payment->minor($payment->refunded), $amount]);

        $this->attempt($payment, fn($stripe) => $stripe->refunds->create(
            ['payment_intent' => $payment->provider_reference, 'amount' => $amount],
            ['idempotency_key' => $key]
        ));
    }

    /**
     * The account a payment belongs to
     * @param \MrJohnMain\Nina\Models\Payment $payment Payment
     * @return \Stripe\StripeClient
     */
    protected function client($payment) {
        return Cashier::stripe();
    }

    protected function attempt($payment, callable $call) {
        try {
            return $call($this->client($payment));
        }
        catch(ApiErrorException $exception) {
            report($exception);

            throw new CheckoutException('We could not complete that with our payment provider. Please try again in a few minutes.', 0, $exception);
        }
    }
}
