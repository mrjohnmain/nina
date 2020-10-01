<?php

namespace MrJohnMain\Nina\Observers;

use MrJohnMain\Nina\Models\Base;
use MrJohnMain\Nina\Models\Image;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class ImageableObserver
{
    /**
     * Handle the record "saved" event.
     *
     * @param  \MrJohnMain\Nina\Models\Base  $record
     * @return void
     */
    public function saved(Base $record)
    {
        $record->saveImages(request());

        foreach(Image::where('type', $record->type)
                            ->where('imageable_identifier', $record->identifier)
                            ->whereNull('imageable_id')
                            ->get() as $image) {
            $record->images()->save($image);
        }
    }
}
