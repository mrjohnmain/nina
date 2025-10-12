<?php

namespace MrJohnMain\Nina\Observers;

use MrJohnMain\Nina\Models\Base;
use MrJohnMain\Nina\Models\PublishDate;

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
        if(!request()->admin && !app()->runningInConsole()) {
            return;
        }

        if($record->published_at && !$record->isPage()) {
            $publish_date = PublishDate::generate($record->published_at);
            $record->publishDates()->sync([$publish_date->id]);

            \MrJohnMain\Nina\Jobs\Cache\PublishDate::dispatch($publish_date);
        }

    }
}