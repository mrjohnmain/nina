<?php

namespace MrJohnMain\Nina\Observers;

use MrJohnMain\Nina\Models\Tag;
use MrJohnMain\Nina\Models\Base;
use MrJohnMain\Nina\Helpers\Cache;
use MrJohnMain\Nina\Models\PublishDate;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class CategorisableObserver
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

        $record->categories()->sync(array_filter(request()->category_id) ?: []);

        if(request()->tag && is_array(request()->tag)) {
            $tags = collect(request()->tag)->map(function($tag_name) {
                $tag_name = trim($tag_name);

                if(!$tag_name)
                    return false;

                return Tag::generate($tag_name);
            })->filter();

            $record->tags()->sync($tags->pluck('id'));

            $tags->each(function($tag) {
                \MrJohnMain\Nina\Jobs\Cache\Tag::dispatch($tag);
            });
        }

        if($record->published_at) {
            $publish_date = PublishDate::generate($record->published_at);
            $record->publishDates()->sync([$publish_date->id]);
        }
    }
}
