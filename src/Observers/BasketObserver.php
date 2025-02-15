<?php

namespace MrJohnMain\Nina\Observers;

use MrJohnMain\Nina\Models\Basket;
use \MrJohnMain\Nina\Observers\BasketObserver;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class BasketObserver
{
    /**
     * Handle the basket "created" event.
     *
     * @param  \MrJohnMain\Nina\Models\Basket  $basket
     * @return void
     */
    public function created(Basket $basket)
    {
        //
    }

    /**
     * Handle the basket "updated" event.
     *
     * @param  \MrJohnMain\Nina\Models\Basket  $basket
     * @return void
     */
    public function updated(Basket $basket)
    {
        
    }

    /**
     * Handle the basket "deleted" event.
     *
     * @param  \MrJohnMain\Nina\Models\Basket  $basket
     * @return void
     */
    public function deleted(Basket $basket)
    {
        //
    }

    /**
     * Handle the basket "restored" event.
     *
     * @param  \MrJohnMain\Nina\Models\Basket  $basket
     * @return void
     */
    public function restored(Basket $basket)
    {
        //
    }

    /**
     * Handle the basket "force deleted" event.
     *
     * @param  \MrJohnMain\Nina\Models\Basket  $basket
     * @return void
     */
    public function forceDeleted(Basket $basket)
    {
        //
    }
}
