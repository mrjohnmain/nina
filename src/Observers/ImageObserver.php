<?php

namespace MrJohnMain\Nina\Observers;

use MrJohnMain\Nina\Models\Image;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class ImageObserver
{
    /**
     * Handle the "saving" event.
     *
     * @param  \MrJohnMain\Nina\Models\Image  $image
     * @return void
     */
    public function saving(Image $image)
    {
        while(!$image->reference || (!$image->exists && Image::findByReference($image->reference))) {
            $image->reference = substr(md5(mt_rand()), 0, 8);
        }
    }

    /**
     * Handle the "saved" event.
     *
     * @param \MrJohnMain\Nina\Models\Image  $image
     * @return void
     */
    public function saved(Image $image)
    {
        $image->caches()->delete();

        if($image->hasNewFile()) {

            $image->deleteFile();

            //Ensure uniqueness by prepending the record ID to the filename
            $filename = $image->id . '-' . $image->clean_new_filename;

            if(\MrJohnMain\Nina\Library\File::pathWritable(config('nina.path.image.full.' . $image->type))) {

                if(rename($image->new_path, config('nina.path.image.full.' . $image->type) . DIRECTORY_SEPARATOR . $filename)) {
                    $image->filename = $filename;
                    $image->new_filename = null;
                    $image->save();
                }
            }
        }
    }

    /**
     * Handle the "deleted" event.
     *
     * @param \MrJohnMain\Nina\Models\Image  $image
     * @return void
     */
    public function deleted(Image $image)
    {
        $image->caches()->delete();

        $image->deleteFile();
    }
}