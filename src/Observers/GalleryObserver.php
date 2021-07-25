<?php

namespace MrJohnMain\Nina\Observers;

use MrJohnMain\Nina\Models\Gallery;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class GalleryObserver
{
    /**
     * Handle the "saving" event.
     *
     * @param  \MrJohnMain\Nina\Models\Gallery  $gallery
     * @return void
     */
    public function saving(Gallery $gallery)
    {
        if(!request()->admin)
            return;

        while(!$gallery->reference || (!$gallery->exists && Gallery::findByReference($gallery->reference))) {
            $gallery->reference = substr(md5(mt_rand()), 0, 8);
        }
    }

}