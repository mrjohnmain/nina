<?php

namespace MrJohnMain\Nina\Traits;

use \MrJohnMain\Nina\Models\Image;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
trait Imageable {

    /**
     * Image relationship
     */
    public function images()
    {
        return $this->morphMany(\MrJohnMain\Nina\Models\Image::class, 'imageable');
    }

    /*
     * Save images
     * @param \Request $request Request
     */
    public function saveImages($request) {

        if(is_array($request->input('image-' . $this->type . '-delete.' . $this->id))) {
            collect($request->input('image-' . $this->type . '-delete.' . $this->id))->each(function($id) {
                if(is_numeric($id)) {
                    if($image = $this->images()->where('id', $id)->first())
                        $image->delete();
                }
                else {
                    $path = config('nina.path.image.upload.' . $this->type) . DIRECTORY_SEPARATOR . $id;

                    if(file_exists($path))
                        unlink($path);
                }
            });
        }

        if(is_array($request->input('image-' . $this->type . '.' . $this->id))) {
            collect($request->input('image-' . $this->type . '.' . $this->id))->each(function($filename) {
                $image = new Image();
                $image->type = $this->type;
                $image->new_filename = $filename;

                if($image->hasNewFile())
                    $this->images()->save($image);
            });
        }
    }

    /*
     * Thumbnail image
     * @return \Image|false
     */
    public function thumbnailImage() {
        if($image = $this->images()->first())
            return $image->thumbnail();
        
        return false;
    }

    /*
     * Preview image
     * @return \Image|false
     */
    public function previewImage() {
        if($image = $this->images()->first())
            return $image->preview();
        
        return false;
    }

    /*
     * Large image
     * @return \Image|false
     */
    public function largeImage() {
        if($image = $this->images()->first())
            return $image->large();
        
        return false;
    }
}
