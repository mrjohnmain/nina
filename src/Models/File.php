<?php

namespace MrJohnMain\Nina\Models;

use MrJohnMain\Nina\Observers\FileableObserver;
use Stancl\Tenancy\Database\Concerns\BelongsToTenant;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
#[ObservedBy([FileableObserver::class])]
class File extends Base {

    use BelongsToTenant;
    use \MrJohnMain\Nina\Traits\Active;
    use \Illuminate\Database\Eloquent\SoftDeletes;

    protected $attributes = [
        'active' => true
    ];

    /**
     * New filename (pre-saving)
     *
     * @var string
     */
    public $new_filename;

    /**
     * Fileable parent relationship
     */
    public function fileable()
    {
        return $this->morphTo();
    }

    /**
     * Get the PK or temp ID
     * @return integer|string
     */
    public function getIdAttribute($value) {
        if($value)
            return $value;

        if(!$this->temp_id)
            $this->temp_id = 'file-' . \Carbon::now()->format('YmdHis') . '-' . rand(0, 999);

        return $this->temp_id;
    }

    /**
     * Get name
     * @return string
     */
    public function getNameAttribute($value) {
        return $value ?: $this->filename;
    }

    /**
     * Get reference
     * @return string
     */
    public function getReferenceAttribute($value) {
        return $this->fileable->id . '_' . $this->id;
    }

    /**
     * Get the clean filename
     * @return string
     */
    public function getCleanFilenameAttribute($value) {
        return preg_replace('/^([0-9]+\-([0-9]+\-)?)+/', '', $this->filename);
    }

    /**
     * Get the clean new filename
     * @return string
     */
    public function getCleanNewFilenameAttribute($value) {
        return preg_replace('/^([0-9]+\-[0-9]+\-)+/', '', $this->new_filename);
    }

    /*
     * Get full URL
     * @return string|false
     */
    public function getUrlAttribute() {
        return route($this->type . '.file.show', [$this->fileable->id, $this->id]);
    }

    /*
     * Get size
     * @return string|false
     */
    public function getSizeAttribute() {
        if($this->hasFile())
            return filesize($this->path());

        return false;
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
        return config('nina.path.file.upload.' . $this->type) . DIRECTORY_SEPARATOR . $this->new_filename;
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
        if($archive)
            return config('nina.path.file.archive.' . $this->type) . DIRECTORY_SEPARATOR . $this->filename;

        return config('nina.path.file.live.' . $this->type) . DIRECTORY_SEPARATOR . $this->filename;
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
        if($this->hasFile() && \MrJohnMain\Nina\Library\File::pathWritable(config('nina.path.file.archive.' . $this->type) )) {
            return rename($this->path(), config('nina.path.file.archive.' . $this->type) . DIRECTORY_SEPARATOR . $this->filename);
        }

        return false;
    }

    /*
     * Check if visible
     * @return boolean
     */
    public function getIsVisibleAttribute() {
        return ($this->fileable && $this->fileable->is_visible) || (\Auth::check() && \Auth::user()->isAuthor());
    }
}
