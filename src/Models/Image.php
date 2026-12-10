<?php

namespace MrJohnMain\Nina\Models;

use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use MrJohnMain\Nina\Observers\ImageObserver;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
#[ObservedBy([ImageObserver::class])]
class Image extends Base implements \MrJohnMain\Nina\Interfaces\Image {

    use \MrJohnMain\Nina\Traits\Image;
    use \MrJohnMain\Nina\Traits\Active;
    use \MrJohnMain\Nina\Traits\Referenceable;
    use \Illuminate\Database\Eloquent\SoftDeletes;

    protected $attributes = [
        'active' => true
    ];

    /**
     * Scope a query to only include media records.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeMedia($query)
    {
        return $query->where('media', true);
    }

    /**
     * Scope a query to only include static (non-media) records.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeStatic($query)
    {
        return $query->where('media', false);
    }

    /**
     * Imageable parent relationship
     */
    public function imageable()
    {
        return $this->morphTo();
    }

    /**
     * Cache relationship
     */
    public function caches()
    {
        return $this->hasMany(ImageCache::class);
    }

    /**
     * Name attribute
     * @return string
     */
    public function getNameAttribute($value)
    {
        if($this->type == 'media' && $this->imageable) {
            return $this->imageable->name;
        }

        return $value;
    }

    /*
     * Check if visible
     * @return boolean
     */
    public function getIsVisibleAttribute() {
        if($this->media) {
            return true;
        }

        if(!$this->active) {
            return false;
        }

        if($this->imageable) {
            return $this->imageable->getIsVisibleAttribute(); //Shouldn't need to call it like this...
        }

        return \Auth::check() && \Auth::user()->isAdmin();
    }

    /**
     * Cache
     * @param string $path Path
     * @return void
     */
    public function cache($path)
    {
        // Cached images are served without any checks, so only those anyone could see
        if(\Auth::guest() && $this->is_visible) {
            $this->caches()->create(['url' => request()->url(), 'path' => $path]);
        }
    }
}
