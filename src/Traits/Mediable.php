<?php

namespace MrJohnMain\Nina\Traits;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
trait Mediable {

    /*
     * Media relationship
     */
    public function media() {
        return $this->belongsToMany(\MrJohnMain\Nina\Models\Media::class, $this->type . '_media')->withPivot(['identifier', 'size', 'featured'])->orderByPivot('featured', 'desc');
    }

    /*
     * Featured media relationship
     * @return \MrJohnMain\Nina\Models\Media
     */
    public function featuredMedia() {
        return $this->media()->wherePivot('featured', true)->first();
    }

    /*
     * Featured media relationship
     * @return \MrJohnMain\Nina\Models\Media
     */
    public function featuredOrFirstMedia() {
        return $this->featuredMedia() ?: $this->media()->first();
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

}
