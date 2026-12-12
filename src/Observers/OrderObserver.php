<?php

namespace MrJohnMain\Nina\Observers;

use MrJohnMain\Nina\Models\Order;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class OrderObserver
{
    private const REFERENCE_LENGTH = 8;

    /**
     * Handle the order "creating" event.
     *
     * @param  \MrJohnMain\Nina\Models\Order  $order
     * @return void
     */
    public function creating(Order $order)
    {
        while(!$order->reference || Order::withTrashed()->where('reference', $order->reference)->exists()) {
            $order->reference = strtoupper(\Str::random(self::REFERENCE_LENGTH));
        }
    }
}
