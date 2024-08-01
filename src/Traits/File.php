<?php

namespace MrJohnMain\Nina\Traits;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
trait File {

    /*
     * Save file
     * @param File $file File
     * @return boolean
     */
    public function saveFile($file) {
        if(!is_dir($this->base_path)) {
            mkdir($this->base_path, 0755, true);
        }

        $filename = $this->id . '_' . $file->getClientOriginalName();

        if($file->move($this->base_path, $filename)) {
            return $this->update(['filename' => $filename]);
        }

        return false;
    }

    /*
     * Has file
     * @return boolean
     */
    public function hasFile() {
        return ($this->path && is_file($this->path));
    }

    /*
     * Path to base folder location
     * @return string
     */
    public function getBasePathAttribute() {
        $suffix = \Str::snake(class_basename(get_called_class()));
        return config('nina.path.' . $suffix) ?: storage_path();
    }

    /*
     * Path to save location
     * @return string
     */
    public function getPathAttribute() {
        if(!$this->filename) {
            return false;
        }

        return $this->base_path . DIRECTORY_SEPARATOR . $this->filename;
    }

    /*
     * Clean filename
     * @return string
     */
    public function getCleanFilenameAttribute() {
        if(!$this->filename) {
            return false;
        }

        return preg_replace('/^[0-9]+_/', '', $this->filename);
    }
}
