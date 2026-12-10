<?php

namespace MrJohnMain\Nina\Traits;

use \MrJohnMain\Nina\Models\Image;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
trait Imageable {

    /** Read several times on most pages that show a record */
    protected $first_image = false;

    /**
     * Image relationship
     */
    public function images()
    {
        return $this->morphMany(Image::class, 'imageable');
    }

    /**
     * Media image relationship
     */
    public function mediaImages()
    {
        return $this->images()->media();
    }

    /**
     * Static image relationship
     */
    public function staticImages()
    {
        return $this->images()->static();
    }

    /*
     * Save images
     * @param \Request $request Request
     */
    public function saveImages($request) {

        $this->first_image = false;

        if(is_array($request->input('image-' . $this->type . '-delete.' . $this->identifier))) {
            collect($request->input('image-' . $this->type . '-delete.' . $this->identifier))->each(function($id) {
                if(is_numeric($id)) {
                    if($image = $this->images()->where('id', $id)->first())
                        $image->delete();
                }
                else {
                    $path = config('nina.path.image.upload.' . $this->type) . DIRECTORY_SEPARATOR . basename($id);

                    if(file_exists($path)) {
                        unlink($path);
                    }
                }
            });
        }

        if(is_array($request->input('image-' . $this->type . '.' . $this->identifier))) {
            collect($request->input('image-' . $this->type . '.' . $this->identifier))->each(function($filename) {
                $image = new Image();
                $image->type = $this->type;
                $image->new_filename = basename($filename);
                $image->imageable_identifier = $this->identifier;

                if($image->hasNewFile()) {
                    $this->images()->save($image);
                }
            });
        }
    }

    /*
     * Get the first image
     * @return \Image|false
     */
    public function getImageAttribute() {
        if($this->first_image === false) {
            $this->first_image = $this->images()->first();
        }

        return $this->first_image;
    }

    /*
     * Thumbnail image
     * @return \Image|false
     */
    public function thumbnailImage() {
        if($image = $this->image) {
            return $image->thumbnail();
        }

        return false;
    }

    /*
     * Preview image
     * @return \Image|false
     */
    public function previewImage() {
        if($image = $this->image) {
            return $image->preview();
        }

        return false;
    }

    /*
     * Large image
     * @return \Image|false
     */
    public function largeImage() {
        if($image = $this->image) {
            return $image->large();
        }

        return false;
    }

    /*
     * Full image
     * @return \Image|false
     */
    public function fullImage() {
        if($image = $this->image) {
            return $image->full();
        }

        return false;
    }

    /*
     * Thumbnail URL
     * @return string|false
     */
    public function thumbnailUrl() {
        if($image = $this->image) {
            return route($this->type . '.image.thumbnail', [$this->identifier, $image->id]);
        }

        return false;
    }

    /*
     * PReview URL
     * @return string|false
     */
    public function previewUrl() {
        if($image = $this->image) {
            return route($this->type . '.image.preview', [$this->identifier, $image->id]);
        }

        return false;
    }

    /*
     * Large URL
     * @return string|false
     */
    public function largeUrl() {
        if($image = $this->image) {
            return route($this->type . '.image.large', [$this->identifier, $image->id]);
        }

        return false;
    }

    /*
     * Full URL
     * @return string|false
     */
    public function fulllUrl() {
        if($image = $this->image) {
            return route($this->type . '.image.full', [$this->identifier, $image->id]);
        }

        return false;
    }

    /*
     * Size
     * @return array|false
     */
    public function getSizeAttribute() {
        if($image = $this->image) {
            return $image->size;
        }

        return false;
    }

    /*
     * Dimensions
     * @return array|false
     */
    public function getDimensionsAttribute() {
        if($image = $this->image) {
            return $image->dimensions;
        }

        return false;
    }

    /*
     * Width
     * @return integer|false
     */
    public function getWidthAttribute() {
        if($image = $this->image) {
            return $image->width;
        }

        return false;
    }

    /*
     * Height
     * @return integer|false
     */
    public function getHeightAttribute() {
        if($image = $this->image) {
            return $image->height;
        }

        return false;
    }

}
