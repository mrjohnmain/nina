<?php

namespace MrJohnMain\Nina\Traits;

use \MrJohnMain\Nina\Models\File;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
trait Fileable {

    /**
     * File relationship
     */
    public function files()
    {
        return $this->morphMany(\MrJohnMain\Nina\Models\File::class, 'fileable');
    }

    /*
     * Save files
     * @param \Request $request Request
     */
    public function saveFiles($request) {

        if(is_array($request->input('file-' . $this->type . '-delete.' . $this->identifier))) {
            collect($request->input('file-' . $this->type . '-delete.' . $this->identifier))->each(function($id) {
                if(is_numeric($id)) {
                    if($file = $this->files()->where('id', $id)->first())
                        $file->delete();
                }
                else {
                    $path = config('nina.path.file.upload.' . $this->type) . DIRECTORY_SEPARATOR . basename($id);

                    if(file_exists($path)) {
                        unlink($path);
                    }
                }
            });
        }

        if(is_array($request->input('file-' . $this->type . '.' . $this->identifier))) {
            collect($request->input('file-' . $this->type . '.' . $this->identifier))->each(function($filename) {
                $file = new File();
                $file->type = $this->type;
                $file->new_filename = basename($filename);

                if($file->hasNewFile()) {
                    $this->files()->save($file);
                }
            });
        }
    }
}
