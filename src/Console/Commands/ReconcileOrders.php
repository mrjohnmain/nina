<?php

namespace MrJohnMain\Nina\Console\Commands;

use Illuminate\Console\Command;
use MrJohnMain\Nina\Exceptions\CheckoutException;
use MrJohnMain\Nina\Library\Checkout;
use MrJohnMain\Nina\Models\Basket;
use MrJohnMain\Nina\Models\Order;

/**
 * A webhook can be missed while a site is down. Without this, its order would stay unpaid, or
 * hold its stock, for ever.
 */
class ReconcileOrders extends Command
{
    private const KEEP_GUEST_BASKETS_DAYS = 30;

    protected $signature = 'nina:reconcile-orders';

    protected $description = 'Ask Stripe about unfinished orders, releasing the stock of those nobody paid for';

    public function handle(Checkout $checkout): int
    {
        $failed = 0;

        $orders = Order::whereNull('charged_at')
            ->whereNull('cancelled_at')
            ->whereHas('payments', fn ($payments) => $payments->where('provider', 'stripe'))
            ->where('created_at', '<', now()->subMinutes((int) config('nina.commerce.payment-minutes')));

        foreach ($orders->lazyById() as $order) {
            try {
                // One the customer finished is only waiting for a slow payment, so must not be stopped
                $order->ordered_at ? $checkout->sync($order) : $checkout->abandon($order);
                $this->line($order->reference.': '.$order->refresh()->status);
            } catch (CheckoutException $exception) {
                $failed++;
                $this->error($order->reference.': '.$exception->getMessage());
            }
        }

        // Nobody can get back to these, as their sessions are long gone
        $abandoned = Basket::open()->whereNull('user_id')->whereNull('order_id')->where('updated_at', '<', now()->subDays(self::KEEP_GUEST_BASKETS_DAYS));
        \MrJohnMain\Nina\Models\BasketItem::whereIn('basket_id', (clone $abandoned)->select('id'))->forceDelete();
        $abandoned->forceDelete();

        return $failed ? self::FAILURE : self::SUCCESS;
    }
}
