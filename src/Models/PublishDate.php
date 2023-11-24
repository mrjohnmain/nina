<?php

namespace MrJohnMain\Nina\Models;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class PublishDate extends Base
{
    protected $casts = ['published_at' => 'datetime', 'created_at' => 'datetime', 'updated_at' => 'datetime'];

    /*
     * Product relationship
     */
    public function products() {
        return $this->belongsToMany(Product::class, 'product_publish_dates');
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
        return $this->belongsToMany(Post::class, 'post_publish_dates');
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
        return $this->belongsToMany(Article::class, 'article_publish_dates');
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

        \DB::table('publish_dates')->where('id', $this->id)->update($data);
    }

    /*
     * Generate publish date
     * @param \Carbon $published_at Published at
     * @return PublishDate
     */
    public static function generate($published_at) {
        if(!$published_at)
            return;

        $reference = $published_at->format('Y-m');

        $publish_date = self::firstOrNew(['reference' => $reference]);

        if(!$publish_date->exists) {
            $publish_date->published_at = $published_at;
            $publish_date->save();
        }

        return $publish_date;
    }
}
