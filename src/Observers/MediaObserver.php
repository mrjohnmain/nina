<?php

namespace MrJohnMain\Nina\Observers;

use MrJohnMain\Nina\Models\Media;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class MediaObserver
{
    /**
     * Handle the "saving" event.
     *
     * @param  \MrJohnMain\Nina\Models\Media  $media
     * @return void
     */
    public function saving(Media $media)
    {
        while(!$media->reference || (!$media->exists && Media::findByReference($media->reference))) {
            $media->reference = substr(md5(mt_rand()), 0, 8);
        }
    }
}