<?php

namespace MrJohnMain\Nina\Traits\Controller;

use Illuminate\Http\Request;
use \MrJohnMain\Nina\Models\File;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
trait FileAdmin {

    public function index(Request $request, $id) {
        if($parent = $this->getParent($id)) {
            $files = $parent->files->map(function($file) use ($parent) {
                return ['id' => $file->id, 'name' => $file->name, 'size' => $file->size, 'url' => $file->url];
            });

            return $this->sendResponse($files);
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

    /**
     * Import uploaded files
     * @param Request $request Request
     * @param string $upload_reference The upload reference from the form
     * @param string $error Error message (pass by reference)
     * @return boolean
     */
    protected function importFiles(Request $request, $upload_reference, &$error) {
        if($files = $request->file($upload_reference)) {

            if(\MrJohnMain\Nina\Library\File::pathWritable(config('nina.path.file.upload.' . $this->type))) {

                //So we can handle singles and multiples the same way
                if(!is_array($files))
                    $files = [$files];

                foreach($files as $file_upload) {
                    $file = \MrJohnMain\Nina\Library\File::load($file_upload);

                    if(!$file->save(config('nina.path.file.upload.' . $this->type))) {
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