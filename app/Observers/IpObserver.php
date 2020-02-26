<?php

namespace App\Observers;

use App\Base;

class IpObserver
{
    /**
     * Handle the design "creating" event.
     *
     * @param  \App\Base  $record
     * @return void
     */
    public function creating(Base $record)
    {
        $record->ip = \Request::ip();
    }
}