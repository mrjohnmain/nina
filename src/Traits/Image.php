<?php

namespace MrJohnMain\Nina\Traits;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
trait Image {

    /** Width, height and dimensions all read the file */
    protected $image_size = null;

    /**
     * New filename (pre-saving)
     *
     * @var string
     */
    public $new_filename;

    /**
     * Get the PK or temp ID
     * @return integer|string
     */
    public function getIdAttribute($value) {
        if($value)
            return $value;

        if(!$this->temp_id)
            $this->temp_id = 'image-' . \Carbon::now()->format('YmdHis') . '-' . rand(0, 999);

        return $this->temp_id;
    }

    /**
     * Get name
     * @return string
     */
    public function getNameAttribute($value) {
        return $value ?: $this->clean_filename;
    }

    /**
     * Get the base filename
     * @return string
     */
    public function getBasenameAttribute() {
        return pathinfo($this->filename, PATHINFO_FILENAME);
    }

    /**
     * Get the clean filename
     * @return string
     */
    public function getCleanFilenameAttribute($value) {
        return preg_replace('/^([0-9]+\-([0-9]+\-)?)+/', '', ($this->filename ?: $this->new_filename));
    }

    /**
     * Get the clean new filename
     * @return string
     */
    public function getCleanNewFilenameAttribute($value) {
        return preg_replace('/^([0-9]+\-[0-9]+\-)+/', '', $this->new_filename);
    }

    /**
     * Path to new file
     * @return string
     */
    public function getPathAttribute() {
        return $this->path();
    }

    /**
     * Path to new file
     * @return string
     */
    public function getNewPathAttribute() {
        return config('nina.path.image.upload.' . $this->type) . DIRECTORY_SEPARATOR . $this->new_filename;
    }

    /**
     * Set the new filename
     * @param string $new_filename The new filename
     */
    public function setNewFilename($new_filename) {
        //Make sure that we only have the file part
        $this->new_filename = basename(str_replace( "\\", '/', $new_filename));
    }

    /**
     * Check if file exists
     * @param boolean [$archive = false] Check in archive
     * @return boolean
     */
    public function hasFile($archive = false) {
        return $this->filename && file_exists($this->path($archive));
    }

    /**
     * Path to file
     * @param boolean [$archive = false] Check in archive
     * @return string
     */
    public function path($archive = false) {
        if($archive) {
            return config('nina.path.image.archive.' . $this->type) . DIRECTORY_SEPARATOR . $this->filename;
        }

        return config('nina.path.image.full.' . $this->type) . DIRECTORY_SEPARATOR . $this->filename;
    }

    /**
     * Check if new file exists
     * @return boolean
     */
    public function hasNewFile() {
        return $this->new_filename && file_exists($this->new_path);
    }

    /**
     * Delete old file
     * @return boolean
     */
    public function deleteFile() {
        if($this->hasFile() && \MrJohnMain\Nina\Library\File::pathWritable(config('nina.path.image.archive.' . $this->type) )) {
            return rename($this->path(), config('nina.path.image.archive.' . $this->type) . DIRECTORY_SEPARATOR . $this->filename);
        }

        return false;
    }

    /*
     * Thumbnail image
     * @return \Image|false
     */
    public function thumbnail() {
        if($this->hasFile()) {
            return \MrJohnMain\Nina\Library\Image::thumbnail($this);
        }

        return false;
    }

    /*
     * Preview image
     * @return \Image|false
     */
    public function preview() {
        if($this->hasFile()) {
            return \MrJohnMain\Nina\Library\Image::preview($this);
        }

        return false;
    }

    /*
     * Large image
     * @return \Image|false
     */
    public function large() {
        if($this->hasFile()) {
            return \MrJohnMain\Nina\Library\Image::large($this);
        }

        return false;
    }

    /*
     * Full image
     * @return \Image|false
     */
    public function full() {
        if($this->hasFile()) {
            return \MrJohnMain\Nina\Library\Image::full($this);
        }

        return false;
    }

    /*
     * Get thumbnail URL
     * @return string|false
     */
    public function getThumbnailUrlAttribute() {
        return route($this->type . '.image.thumbnail', [$this->imageable_identifier, $this->id]);
    }

    /*
     * Get preview URL
     * @return string|false
     */
    public function getPreviewUrlAttribute() {
        return route($this->type . '.image.preview', [$this->imageable_identifier, $this->id]);
    }

    /*
     * Get thumbnail URL
     * @return string|false
     */
    public function getLargeUrlAttribute() {
        return route($this->type . '.image.large', [$this->imageable_identifier, $this->id]);
    }

    /*
     * Get full URL
     * @return string|false
     */
    public function getFullUrlAttribute() {
        return route($this->type . '.image.full', [$this->imageable_identifier, $this->id]);
    }

    /*
     * Get thumbnail URL
     * @return string|false
     */
    public function getThumbnailWidthUrlAttribute() {
        return route($this->type . '.image.width', [$this->imageable_identifier, $this->id, 'width' => config('nina.image.dimensions.thumbnail.x')]);
    }

    /*
     * Get preview URL
     * @return string|false
     */
    public function getPreviewWidthUrlAttribute() {
        return route($this->type . '.image.width', [$this->imageable_identifier, $this->id, 'width' => config('nina.image.dimensions.preview.x')]);
    }

    /*
     * Get thumbnail URL
     * @return string|false
     */
    public function getLargeWidthUrlAttribute() {
        return route($this->type . '.image.width', [$this->imageable_identifier, $this->id, 'width' => config('nina.image.dimensions.large.x')]);
    }

    /*
     * Get thumbnail URL
     * @return string|false
     */
    public function getThumbnailHeightUrlAttribute() {
        return route($this->type . '.image.height', [$this->imageable_identifier, $this->id, 'height' => config('nina.image.dimensions.thumbnail.y')]);
    }

    /*
     * Get preview URL
     * @return string|false
     */
    public function getPreviewHeightUrlAttribute() {
        return route($this->type . '.image.height', [$this->imageable_identifier, $this->id, 'height' => config('nina.image.dimensions.preview.y')]);
    }

    /*
     * Get thumbnail URL
     * @return string|false
     */
    public function getLargeHeightUrlAttribute() {
        return route($this->type . '.image.height', [$this->imageable_identifier, $this->id, 'height' => config('nina.image.dimensions.large.y')]);
    }

    /*
     * Get full URL
     * @return string|false
     */
    public function getUrlAttribute() {
        return $this->full_url;
    }

    /*
     * Get size
     * @return string|false
     */
    public function getSizeAttribute() {
        if($this->hasFile()) {
            return round(filesize($this->path()) / 1000) . ' kB';
        }

        return false;
    }

    /*
     * Dimensions
     * @return array|false
     */
    public function getDimensionsAttribute() {
        if($this->hasFile()) {
            return $this->image_size ??= getimagesize($this->path());
        }

        return false;
    }

    /*
     * Width
     * @return integer|false
     */
    public function getWidthAttribute() {
        if($dimensions = $this->dimensions) {
            return $dimensions[0];
        }

        return false;
    }

    /*
     * Height
     * @return integer|false
     */
    public function getHeightAttribute() {
        if($dimensions = $this->dimensions) {
            return $dimensions[1];
        }

        return false;
    }
}
