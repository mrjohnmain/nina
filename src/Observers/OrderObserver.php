<?php

namespace MrJohnMain\Nina\Observers;

use MrJohnMain\Nina\Models\Order;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class OrderObserver
{
    /**
     * Handle the order "created" event.
     *
     * @param  \MrJohnMain\Nina\Models\Order  $order
     * @return void
     */
    public function created(Order $order)
    {
        //
    }

    /**
     * Handle the order "updated" event.
     *
     * @param  \MrJohnMain\Nina\Models\Order  $order
     * @return void
     */
    public function updated(Order $order)
    {
        
    }

    /**
     * Handle the order "deleted" event.
     *
     * @param  \MrJohnMain\Nina\Models\Order  $order
     * @return void
     */
    public function deleted(Order $order)
    {
        //
    }

    /**
     * Handle the order "restored" event.
     *
     * @param  \MrJohnMain\Nina\Models\Order  $order
     * @return void
     */
    public function restored(Order $order)
    {
        //
    }

    /**
     * Handle the order "force deleted" event.
     *
     * @param  \MrJohnMain\Nina\Models\Order  $order
     * @return void
     */
    public function forceDeleted(Order $order)
    {
        //
    }
}
