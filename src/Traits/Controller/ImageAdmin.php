<?php

namespace MrJohnMain\Nina\Traits\Controller;

use Illuminate\Http\Request;
use \MrJohnMain\Nina\Models\Image;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
trait ImageAdmin {

    public function index(Request $request, $id) {
        if($parent = $this->getParent($id)) {
            return $this->sendResponse($parent->staticImages->map(function($image) use ($parent) {
                return ['id' => $image->id, 'name' => $image->name, 'size' => $image->size, 'dataURL' => $image->thumbnail];
            }));
        }

        abort(404);
    }

    public function media(Request $request, $id) {
        if($parent = $this->getParent($id)) {
            return $this->sendResponse($parent->mediaImages->map(function($image) use ($parent) {
                return ['id' => $image->id, 'name' => $image->name, 'size' => $image->size, 'dataURL' => $image->thumbnail];
            }));
        }

        abort(404);
    }

    public function store(Request $request, $id) {
        if($this->importFiles($request, 'file', $error))
            return $this->sendSuccess();
        else {
            return $this->sendFailure($error);
        }
    }

    public function storeMedia(Request $request, $id) {
        return $this->importMedia($request, 'file', $id);
    }

    /**
     * Import uploaded file for media (embed etc)
     * These get put direct into their final location
     * @param Request $request Request
     * @param string $upload_name The upload name from the form
     * @param string $imageable_identifier The imageable identifier from the form
     * @return boolean
     */
    protected function importMedia(Request $request, $upload_name, $imageable_identifier) {
        if($file_upload = $request->file($upload_name)) {

            if(\MrJohnMain\Nina\Library\file::pathWritable(config('nina.path.image.upload.' . $this->type))) {

                $file = \MrJohnMain\Nina\Library\File::load($file_upload);

                //Ensure uniqueness by prepending the record reference to the filename
                //$file->name = $imageable_identifier . '-' . $file->name;

                if($file->save(config('nina.path.image.upload.' . $this->type))) {

                    $image = new Image;
                    $image->imageable_identifier = $imageable_identifier;
                    $image->type = $this->type;
                    $image->new_filename = $file->name;
                    $image->media = true;

                    if($image->hasNewFile()) {
                        $image->save();

                        return response()->json(['location' => $image->url]);
                    }

                    abort(404);
                }

                $error = $file->error();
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
     * @param string $upload_name The upload name from the form
     * @param string $error Error message (pass by reference)
     * @return boolean
     */
    protected function importFiles(Request $request, $upload_name, &$error) {
        if($files = $request->file($upload_name)) {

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

    /**
     * Get parent
     * @param integer $id ID
     * @return \MrJohnMain\Nina\Models\Base
     */
    protected function getParent($id) {
        return forward_static_call([$this->getClassName(), 'find'], $id);
    }

    /**
     * Generate directory helper class name
     * @return string
     */
    protected function getClassName() {
        return '\MrJohnMain\Nina\Models\\' . str_replace('Controller', '', ucwords($this->type));
    }
}