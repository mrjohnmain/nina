<?php

namespace MrJohnMain\Nina\Observers;

use MrJohnMain\Nina\Jobs\Cache\Recache;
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
        $record->cache();

        if($record->wasChanged(['active', 'published_at', 'registered'])) {
            $this->recacheCollections($record);
        }

        if(!request()->admin && !app()->runningInConsole()) {
            return;
        }

        if($record->published_at && !$record->isPage()) {
            $previous = $record->publishDates()->get();
            $publish_date = PublishDate::generate($record->published_at);
            $record->publishDates()->sync([$publish_date->id]);

            $previous->push($publish_date)->unique('id')->each(fn($date) => Recache::dispatch($date));
        }
    }

    /**
     * Handle the record "deleted" event.
     *
     * @param  \MrJohnMain\Nina\Models\Base  $record
     * @return void
     */
    public function deleted(Base $record)
    {
        $this->recacheCollections($record);
    }

    /**
     * Handle the record "restored" event.
     *
     * @param  \MrJohnMain\Nina\Models\Base  $record
     * @return void
     */
    public function restored(Base $record)
    {
        $this->recacheCollections($record);
    }

    /**
     * Update the counts held by whatever this record belongs to
     * @param \MrJohnMain\Nina\Models\Base $record Record
     * @return void
     */
    protected function recacheCollections(Base $record)
    {
        foreach(['categories', 'tags', 'publishDates'] as $relation) {
            if(method_exists($record, $relation)) {
                $record->{$relation}()->get()->each(fn($collection) => Recache::dispatch($collection));
            }
        }
    }
}
