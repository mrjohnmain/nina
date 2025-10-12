<?php

namespace MrJohnMain\Nina\Models;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class TempImage extends \Eloquent implements \MrJohnMain\Nina\Interfaces\Image {

    public string $type;
    public string $filename;

    public function __construct() {}

    /**
     * Check if file exists
     * @param boolean [$archive = false] Check in archive
     * @return boolean
     */
    public function hasFile() {
        return $this->filename && file_exists($this->path);
    }

    /**
     * Get the base filename
     * @return string
     */
    public function getBasenameAttribute() {
        return pathinfo($this->filename, PATHINFO_FILENAME);
    }

    /**
     * Path to file
     * @return string
     */
    public function getPathAttribute() {
        return config('nina.path.image.upload.' . $this->type) . DIRECTORY_SEPARATOR . $this->filename;
    }

    /**
     * Cache
     * @param string $path Path
     * @return void
     */
    public function cache($path)
    {
    }
    
}