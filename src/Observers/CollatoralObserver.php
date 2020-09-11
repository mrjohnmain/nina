<?php

namespace MrJohnMain\Nina\Observers;

use MrJohnMain\Nina\Models\Tag;
use MrJohnMain\Nina\Models\Base;
use MrJohnMain\Nina\Helpers\Cache;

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
        if(!request()->admin)
            return;

        //Hanging off this flag because it should cover our needs - will be dirty if new, or if changed from visible to not
        if($record->isDirty('active') || $record->isDirty('registered')) {
            \MrJohnMain\Nina\Jobs\Cache\Collatoral::dispatch($record);
        }
    }
}
