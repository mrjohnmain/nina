<?php

namespace App\Observers;

use App\Image;

abstract class ImageObserver
{
    /**
     * Handle the "saved" event.
     *
     * @param \App\Model\Image  $image
     * @return void
     */
    public function saved(Image $image)
    {
        if($image->hasNewFile()
            && ($folder = $this->getFolder($image))) {

            $image->deleteFile();

            //Ensure uniqueness by prepending the record ID to the filename
            $new_filename = $image->id . '_' . $image->new_filename;

            if(rename($image->newPath(), $folder . DIRECTORY_SEPARATOR . $new_filename)) {
                $image->filename = $new_filename;
                $image->new_filename = null;
                $image->save();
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