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
        while(!$media->reference || Media::findByReference($media->reference)) {
            $media->reference = substr(md5(mt_rand()), 0, 8);
        }
    }

    /**
     * Handle the "saved" event.
     *
     * @param \MrJohnMain\Nina\Models\Media  $media
     * @return void
     */
    public function saved(Media $media)
    {
        if($media->hasNewFile()) {

            $media->deleteFile();

            //Ensure uniqueness by prepending the record ID to the filename
            $filename = $media->id . '-' . $media->clean_new_filename;

            if(\MrJohnMain\Nina\Library\File::pathWritable(config('nina.path.image.full.' . $media->type))) {

                if(rename($media->new_path, config('nina.path.image.full.' . $media->type) . DIRECTORY_SEPARATOR . $filename)) {
                    $media->filename = $filename;
                    $media->new_filename = null;
                    $media->save();
                }
            }
        }
    }

    /**
     * Handle the "deleted" event.
     *
     * @param \MrJohnMain\Nina\Models\Media  $media
     * @return void
     */
    public function deleted(Media $media)
    {
        $media->deleteFile();
    }
}