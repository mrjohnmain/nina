<?php

namespace MrJohnMain\Nina\Observers;

use MrJohnMain\Nina\Models\Tag;
use MrJohnMain\Nina\Models\Base;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class TagObserver
{
    /**
     * Handle the "saved" event.
     *
     * @param  \MrJohnMain\Nina\Models\Base  $record
     * @return void
     */
    public function saved(Base $record)
    {
        $record->tags()->delete();

        if(request()->tag && is_array(request()->tag)) {
            foreach(request()->tag as $tag) {
                $record->tags()->create(['name' => $tag]);
            }
        }
    }
}
