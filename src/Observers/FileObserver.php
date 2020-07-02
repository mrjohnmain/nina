<?php

namespace MrJohnMain\Nina\Observers;

use MrJohnMain\Nina\Models\File;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class FileObserver
{
    /**
     * Handle the "saved" event.
     *
     * @param \MrJohnMain\Nina\Models\File  $File
     * @return void
     */
    public function saved(File $file)
    {
        if($file->hasNewFile()) {

            $file->deleteFile();

            //Ensure uniqueness by prepending the record ID to the filename
            $filename = $file->id . '-' . $file->clean_new_filename;

            if(\MrJohnMain\Nina\Library\File::pathWritable(config('nina.path.file.live.' . $file->type))) {

                if(rename($file->new_path, config('nina.path.file.live.' . $file->type) . DIRECTORY_SEPARATOR . $filename)) {
                    $file->filename = $filename;
                    $file->new_filename = null;
                    $file->save();
                }
            }
        }
    }

    /**
     * Handle the "deleted" event.
     *
     * @param \MrJohnMain\Nina\Models\File  $file
     * @return void
     */
    public function deleted(File $file)
    {
        $file->deleteFile();
    }
}