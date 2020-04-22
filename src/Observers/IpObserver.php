<?php

namespace MrJohnMain\Nina\Observers;

use MrJohnMain\Nina\Models\Base;

class IpObserver
{
    /**
     * Handle the design "creating" event.
     *
     * @param  \MrJohnMain\Nina\Base  $record
     * @return void
     */
    public function creating(Base $record)
    {
        $record->ip = \Request::ip();
    }
}