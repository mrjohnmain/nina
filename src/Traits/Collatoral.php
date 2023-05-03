<?php

namespace MrJohnMain\Nina\Traits;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
trait Collatoral {

    /**
     * Scope a query to only include visible records.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeVisible($query)
    {
        if(\Auth::check())
            return $query->live();

        return $query->unregistered(); 
    }

    /**
     * Scope a query to only include live registered records.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeRegistered($query)
    {
        return $query->live()->where($this->getTable() . '.registered_only', true); 
    }

    /**
     * Scope a query to only include live unregistered records.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeUnregistered($query)
    {
        return $query->live()->where($this->getTable() . '.registered_only', false); 
    }

    /**
     * Scope a query to only include live records.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeLive($query)
    {
        return $query->active()->where($this->getTable() . '.published_at', '<=', now());
    }

    /**
     * Scope a query to only include not live records.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeNotLive($query)
    {
        return $query->where(function($where) {
                    return $where->where($this->getTable() . '.published_at', '>', now())
                                    ->orWhere($this->getTable() . '.active', false);
                });
    }

    /**
     * Check if live
     * @return booelan
     */
    public function getLiveAttribute()
    {
        return $this->active && $this->published_at->lte(now());
    }

    /**
     * Check if visible
     * @return booelan
     */
    public function getIsVisibleAttribute()
    {
        return $this->live && (\Auth::check() || !$this->registered_only);
    }

    /*
     * Check if authorised
     * @return boolean
     */
    public function getAuthorisedAttribute() {
        return $this->is_visible || (\Auth::check() && ($this->isMine() || \Auth::user()->isAdmin()));
    }

    /*
     * Get media
     * @return \Collection
     */
    public function getMedia() {
        if($this->exists) {
            return $this->media;
        }

        $table = $this->type . '_media';

        return \MrJohnMain\Nina\Models\Media::select('media.*')
                                                    ->join($table, $table . '.media_id', '=', 'media.id')
                                                    ->where($table . '.identifier', $this->identifier)
                                                    ->get();
    }

    /*
     * Check if has media
     * @param \MrJohnMain\Nina\Models\Media
     * @return boolean
     */
    public function hasMedia($media) {
        if($this->exists) {
            return $this->media()->pluck('media.id')->contains($media->id);
        }

        return \DB::table($this->type . '_media')->where('media_id', $media->id)->where('identifier', $this->identifier)->count() > 0;
    }

    /**
     * Check if article
     * @return boolean
     */
    public function isArticle() {
        return $this->type == 'article';
    }
    /**
     * Check if page
     * @return boolean
     */
    public function isPage() {
        return $this->type == 'page';
    }

    /**
     * Check if product
     * @return boolean
     */
    public function isProduct() {
        return $this->type == 'product';
    }

    /**
     * Check if post
     * @return boolean
     */
    public function isPost() {
        return $this->type == 'post';
    }
}
