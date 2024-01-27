<?php

namespace MrJohnMain\Nina\Observers;

use MrJohnMain\Nina\Models\Base;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class MediableObserver
{
    /**
     * Handle the record "saved" event.
     *
     * @param  \MrJohnMain\Nina\Models\Base  $record
     * @return void
     */
    public function saved(Base $record)
    {
        \DB::table($record->type . '_media')->where('identifier', $record->identifier)->update([$record->type . '_id' => $record->id, 'featured' => false]);

        if(request()->featured_media_id) {
            \DB::table($record->type . '_media')->where('identifier', $record->identifier)->where('media_id', request()->featured_media_id)->update(['featured' => true]);
        }
    }
}
