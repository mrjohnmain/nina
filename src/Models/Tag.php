<?php

namespace MrJohnMain\Nina\Models;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Tag extends Base
{
    /*
     * Post relationship
     */
    public function posts() {
        return $this->belongsToMany(Post::class, 'post_tags');
    }

    /*
     * Article relationship
     */
    public function articles() {
        return $this->belongsToMany(Article::class, 'article_tags');
    }
}
