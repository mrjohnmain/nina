<?php

namespace MrJohnMain\Nina\Models;

use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use MrJohnMain\Nina\Observers\TagObserver;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
#[ObservedBy([TagObserver::class])]
class Tag extends Base
{
    use \MrJohnMain\Nina\Traits\CountsCollateral;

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
     * Visible product relationship
     */
    public function visibleProducts() {
        return $this->products()->visible();
    }

    /*
     * Unregistered product relationship
     */
    public function unregisteredLiveProducts() {
        return $this->products()->unregistered();
    }

    /*
     * Registered product relationship
     */
    public function registeredLiveProducts() {
        return $this->products()->registered();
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
     * Visible post relationship
     */
    public function visiblePosts() {
        return $this->posts()->visible();
    }

    /*
     * Unregistered post relationship
     */
    public function unregisteredLivePosts() {
        return $this->posts()->unregistered();
    }

    /*
     * Registered post relationship
     */
    public function registeredLivePosts() {
        return $this->posts()->registered();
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
     * Visible article relationship
     */
    public function visibleArticles() {
        return $this->articles()->visible();
    }

    /*
     * Unregistered article relationship
     */
    public function unregisteredLiveArticles() {
        return $this->articles()->unregistered();
    }

    /*
     * Registered article relationship
     */
    public function registeredLiveArticles() {
        return $this->articles()->registered();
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
