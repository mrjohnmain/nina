<?php

namespace MrJohnMain\Nina\Library;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Asset {

    protected $name;
    protected $file = false;
    protected $error = false;
    protected $error_text = null;

    /**
     * Constructor
     * @param \File [$file=null] The file
     */
    public function __construct($file = null) {
        if($file) {
            $this->file = $file;
            $this->name = $file->getClientOriginalName();
            $this->error = $file->getError();
        }
    }

    /**
     * Check if we have an uploaded file
     * @return boolean
     */
    public function hasFile() {
        return ($this->file && $this->file->isValid());
    }

    /**
     * Get the file name
     * @return string
     */
    public function getName() {
        return $this->name;
    }

    /**
     * Get the file name
     * @param string $name Name
     */
    public function setName($name) {
        return $this->name = $name;
    }

    /**
     * Check if public
     * @return string
     */
    public function isPublic() {
        return $this->getPath()->;
    }


    /**
     * Get the file path
     * @return string
     */
    public function getPath() {
        return $this->hasFile() ? $this->file->getPath() : '';
    }

    /**
     * Get the file path
     * @return string
     */
    public function getUrl() {
        return $this->hasFile() ? $this->file->getPath() : '';
    }
    
    /**
     * Get the file extension
     * @return string
     */
    public function getExtension() {
        return $this->hasFile() ? $this->file->getClientOriginalExtension() : '';
    }
    
    /**
     * Get the mime type
     * @return string
     */
    public function getMimeType() {
        return $this->hasFile() ? $this->file->getClientMimeType() : '';
    }
    
    /**
     * Get the size
     * @return string
     */
    public function getSize() {
        return $this->hasFile() ? $this->file->getClientSize() : '';
    }
    
    /**
     * Save to path
     * @param string $path Path
     * @param string [$name=null] Name
     * @return boolean
     */
    public function save($path, $name = null) {
        $name = $name ?: $this->name;

        if(!$this->hasFile())
            return false;
        
        if(!self::pathWritable($path)) {
            $this->error = 9;
            return false; 
        }

        try {
            $this->file->move($path, $name);
            return true;
        }
        catch(\RuntimeException $e) {
            $this->error_text = $e->getMessage();
            return false;
        }
    }
    
    /**
     * Save the file to the given path
     * @param string $path The path to save to
     * @return boolean
     */
    public function extract($path) {
        if($this->hasFile()) {
            if(self::pathWritable($path)) {
                if($this->getExtension() == 'zip') {
                    $zip = new \ZipArchive;
                    $res = $zip->open($this->file->getPathname());
                    if ($res === true) {
                        $success = $zip->extractTo($path);
                        $zip->close();
                        
                        if($success)
                            return true;
                        else {
                            $this->error = 10;
                            return false;
                        }
                    }
                }
                else
                    return $this->save($path);
            }
        }
        
        $this->error = 9;
        return false;
    }
    
    /**
     * Get any upload error description
     * @return string
     */
    public function error() {
        if($this->error_text) {
            return $this->error_text;
        }
        elseif($this->error) {
            switch($this->error) {
    
                case '1':
                    return 'The uploaded file exceeds the upload_max_filesize directive in php.ini';
                case '2':
                    return 'The uploaded file exceeds the MAX_FILE_SIZE directive that was specified in the HTML form';
                case '3':
                    return 'The uploaded file was only partially uploaded';
                case '4':
                    return 'No file was uploaded';
                case '6':
                    return 'Missing a temporary folder';
                case '7':
                    return 'Failed to write file to disk';
                case '8':
                    return 'File upload stopped by extension';
                case '9':
                    return 'File upload folder was not writable';
                case '10':
                    return 'Zip archive could not be extracted';
                case '999':
                default:
                    return 'An error occurred';
            }
        }
        else
            return 'Parameter not found';
    }
    
    /**
     * Check if the path is writable
     * @return boolean
     */
    public static function pathWritable($path) {
        return (is_dir($path) || mkdir($path, 0755, true)) && is_writable($path);
    }

    /**
     * Save the file to the given path
     * @param string $path The path to save to
     * @return boolean
     */
    public static function load($file) {
        return new self($file);
    }
}