<?php

namespace MrJohnMain\Nina\Observers;

use MrJohnMain\Nina\Models\Tag;
use MrJohnMain\Nina\Models\Base;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class TaggableObserver
{
    /**
     * Handle the record "saved" event.
     *
     * @param  \MrJohnMain\Nina\Models\Base  $record
     * @return void
     */
    public function saved(Base $record)
    {
        if(!request()->admin) {
            return;
        }

        if(request()->tag && is_array(request()->tag)) {
            $tags = collect(request()->tag)->map(function($tag_name) {
                $tag_name = trim($tag_name);

                if(!$tag_name)
                    return false;

                return Tag::generate($tag_name);
            })->filter();

            $previous = $record->tags()->get();

            $record->tags()->sync($tags->pluck('id'));

            $previous->merge($tags)->unique('id')->each(fn($tag) => \MrJohnMain\Nina\Jobs\Cache\Recache::dispatch($tag));
        }
    }
}
