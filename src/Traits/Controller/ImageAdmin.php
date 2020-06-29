<?php

namespace MrJohnMain\Nina\Traits\Controller;

use Illuminate\Http\Request;
use \MrJohnMain\Nina\Models\Image;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
trait ImageAdmin {

    public function store(Request $request, $id) {
        if($this->importFiles($request, 'file', $error))
            return $this->sendSuccess();
        else {
            return $this->sendFailure($error);
        }
    }

    public function media(Request $request, $id, $reference) {
        return $this->importMedia($request, 'file', $reference);
    }

    /**
     * Import uploaded file for media (embed etc)
     * These get put direct into their final location
     * @param Request $request Request
     * @param string $upload_name The upload name from the form
     * @param string $imageable_reference The imageable reference from the form
     * @return boolean
     */
    protected function importMedia(Request $request, $upload_name, $imageable_reference) {
        if($file_upload = $request->file($upload_name)) {

            if(\MrJohnMain\Nina\Library\file::pathWritable(config('nina.path.image.full.' . $this->type))) {

                $file = \MrJohnMain\Nina\Library\File::load($file_upload);

                //Ensure uniqueness by prepending the record reference to the filename
                $file->name = $imageable_reference . '-' . $file->name;

                if($file->save(config('nina.path.image.full.' . $this->type))) {
                    $error = $file->error();

                    $image = Image()
                        $image->filename = $filename;
                        $image->new_filename = null;
                        $image->media = true;
                        $image->save();
                    }

                    return response()->json(['location' => $image->url]);
                }
            }
            else {
                return $this->sendFailure('Asset folder is not writable');
            }
        }

        return $this->sendFailure('Upload failed');
    }

    /**
     * Import uploaded files
     * @param Request $request Request
     * @param string $upload_reference The upload reference from the form
     * @param string $error Error message (pass by reference)
     * @return boolean
     */
    protected function importFiles(Request $request, $upload_reference, &$error) {
        if($files = $request->file($upload_reference)) {

            if(\MrJohnMain\Nina\Library\File::pathWritable(config('nina.path.image.upload.' . $this->type))) {

                //So we can handle singles and multiples the same way
                if(!is_array($files))
                    $files = [$files];

                foreach($files as $file_upload) {
                    $file = \MrJohnMain\Nina\Library\File::load($file_upload);

                    if(!$file->save(config('nina.path.image.upload.' . $this->type))) {
                        $error = $file->error();
                        return false;
                    }
                }
            }
            else {
                $error = 'Upload folder is not writable';
                return false;
            }
        }

        return true;
    }
}