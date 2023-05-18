<?php

namespace MrJohnMain\Nina\Models;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class ImageCache extends Base
{
    /**
     * Define the table name
     *
     * @var string
     */
    protected $table = 'image_cache';

    /*
     * User relationship
     */
    public function image() {
        return $this->belongsTo(Image::class);
    }

    /*
     * Find by URL
     * @param string $url URL
     * @return ImageCache
     */
    public static function findByUrl($url) {
        return self::where('url', $url)->first();
    }
}
