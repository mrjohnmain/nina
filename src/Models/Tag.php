<?php

namespace MrJohnMain\Nina\Models;

use MrJohnMain\Nina\Observers\TagObserver;
use Stancl\Tenancy\Database\Concerns\BelongsToTenant;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
#[ObservedBy([TagObserver::class])]
class Tag extends Base
{
    use BelongsToTenant;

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
     * Cache
     */
    public function cache() {
        $data = [
            'product_count' => $this->products()->count(),
            'post_count' => $this->posts()->count(),
            'article_count' => $this->articles()->count(),
            'unregistered_live_product_count' => $this->unregisteredLiveProducts()->count(),
            'unregistered_live_post_count' => $this->unregisteredLivePosts()->count(),
            'unregistered_live_article_count' => $this->unregisteredLiveArticles()->count(),
            'registered_live_product_count' => $this->liveProducts()->count(),
            'registered_live_post_count' => $this->livePosts()->count(),
            'registered_live_article_count' => $this->liveArticles()->count(),
        ];

        \DB::table('tags')->where('id', $this->id)->update($data);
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
