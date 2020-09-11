<?php

namespace MrJohnMain\Nina\Models;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Tag extends Base
{
    /*
     * Product relationship
     */
    public function products() {
        return $this->belongsToMany(Product::class, 'product_tags');
    }

    /*
     * Live product relationship
     */
    public function liveProducts() {
        return $this->products()->live();
    }

    /*
     * Post relationship
     */
    public function posts() {
        return $this->belongsToMany(Post::class, 'post_tags');
    }

    /*
     * Live post relationship
     */
    public function livePosts() {
        return $this->posts()->live();
    }

    /*
     * Article relationship
     */
    public function articles() {
        return $this->belongsToMany(Article::class, 'article_tags');
    }

    /*
     * Live article relationship
     */
    public function liveArticles() {
        return $this->articles()->live();
    }

    /*
     * Registered article relationship
     */
    public function registeredArticles() {
        return $this->articles()->live();
    }

    /*
     * Cache
     */
    public function cache() {

    }

    /*
     * Generate tag
     * @param string $name Name
     * @return Tag
     */
    public static function generate($name) {
        $name = trim($name);
        $reference = \Str::kebab($name);

        $tag = self::firstOrNew(['reference' => $reference]);

        if(!$tag->exists) {
            $tag->name = $name;
            $tag->save();
        }

        return $tag;
    }
}
