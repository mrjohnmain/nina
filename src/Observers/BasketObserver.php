<?php

namespace MrJohnMain\Nina\Observers;

use MrJohnMain\Nina\Models\Basket;

class BasketObserver
{
    /**
     * Handle the basket "created" event.
     *
     * @param  \App\Basket  $basket
     * @return void
     */
    public function created(Basket $basket)
    {
        //
    }

    /**
     * Handle the basket "updated" event.
     *
     * @param  \App\Basket  $basket
     * @return void
     */
    public function updated(Basket $basket)
    {
        
    }

    /**
     * Handle the basket "deleted" event.
     *
     * @param  \App\Basket  $basket
     * @return void
     */
    public function deleted(Basket $basket)
    {
        //
    }

    /**
     * Handle the basket "restored" event.
     *
     * @param  \App\Basket  $basket
     * @return void
     */
    public function restored(Basket $basket)
    {
        //
    }

    /**
     * Handle the basket "force deleted" event.
     *
     * @param  \App\Basket  $basket
     * @return void
     */
    public function forceDeleted(Basket $basket)
    {
        //
    }
}
