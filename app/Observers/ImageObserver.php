<?php

namespace App\Observers;

use App\Image;

class ImageObserver
{
    /**
     * Handle the "saved" event.
     *
     * @param \App\Model\Image  $image
     * @return void
     */
    public function saved(Image $image)
    {
        if($image->hasNewFile()) {

            $image->deleteFile();

            //Ensure uniqueness by prepending the record ID to the filename
            $filename = $image->id . '-' . $image->new_filename;

            if(\App\Library\File::pathWritable(config('app.path.image.full.' . $image->type))) {

                if(rename($image->new_path, config('app.path.image.full.' . $image->type) . DIRECTORY_SEPARATOR . $filename)) {
                    $image->filename = $filename;
                    $image->new_filename = null;
                    $image->save();
                }
            }
        }
    }

    /**
     * Handle the "force deleted" event.
     *
     * @param \App\Model\Image  $image
     * @return void
     */
    public function forceDeleted(Image $image)
    {
        $image->deleteFile();
    }
}