<?php

namespace MrJohnMain\Nina\Observers;

use MrJohnMain\Nina\Models\Base;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class CollatoralObserver
{
    /**
     * Handle the record "saved" event.
     *
     * @param  \MrJohnMain\Nina\Models\Base  $record
     * @return void
     */
    public function saved(Base $record)
    {
        //Hanging off this flag because it should cover our needs - will be dirty if new, or if changed from visible to not
        if($record->isDirty('active')) {
            MrJohnMain\Nina\Helpers\Cache::record($record);
        }
    }
}
