<?php

namespace MrJohnMain\Nina\Observers;

use MrJohnMain\Nina\Models\Base;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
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