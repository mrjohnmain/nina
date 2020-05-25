<?php

namespace MrJohnMain\Nina\Models;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Category extends Base
{
    use \MrJohnMain\Nina\Traits\Active;
    use \MrJohnMain\Nina\Traits\Orderable;
    use \MrJohnMain\Nina\Traits\Sequenced;
    use \MrJohnMain\Nina\Traits\Contentable;
    use \Illuminate\Database\Eloquent\SoftDeletes;

    /**
     * Scope a query to only include root records.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeRoot($query)
    {
        return $query->whereNull('parent_id');
    }

    /**
     * Scope a query to only include product records.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeProduct($query)
    {
        return $query->where('product', true);
    }

    /**
     * Scope a query to only include article records.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeArticle($query)
    {
        return $query->where('article', true);
    }

    /**
     * Scope a query to only include post records.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopePost($query)
    {
        return $query->where('post', true);
    }

    /**
     * Product relationship
     */
    public function products() {
        return $this->belongsToMany(\MrJohnMain\Nina\Models\Product::class, 'product_categories');
    }

    /**
     * Display product relationship
     */
    public function displayProducts() {
        return $this->products()->active();
    }

    /**
     * Display hierarchical product relationship
     */
    public function displayProductsHierarchy() {
        return Product::active()->select('products.*')
                            ->join('product_categories', 'product_categories.product_id', '=', 'products.id')
                            ->whereIn('product_categories.category_id', $this->descendants->pluck('id')->push($this->id));
    }

    /**
     * Post relationship
     */
    public function posts() {
        return $this->belongsToMany(\MrJohnMain\Nina\Models\Post::class, 'post_categories');
    }

    /**
     * Display post relationship
     */
    public function displayPosts() {
        return $this->posts()->live()->active();
    }

    /**
     * Display hierarchical post relationship
     */
    public function displayPostsHierarchy() {
        return Post::live()->active()->select('posts.*')
                            ->join('post_categories', 'post_categories.product_id', '=', 'posts.id')
                            ->whereIn('post_categories.category_id', $this->descendants->pluck('id')->push($this->id));
    }

    /**
     * Article relationship
     */
    public function articles() {
        return $this->belongsToMany(\MrJohnMain\Nina\Models\Article::class, 'article_categories');
    }

    /**
     * Display article relationship
     */
    public function displayArticles() {
        return $this->articles()->live()->active();
    }

    /**
     * Display hierarchical article relationship
     */
    public function displayArticlesHierarchy() {
        return Article::live()->active()->select('articles.*')
                            ->join('article_categories', 'post_categories.product_id', '=', 'articles.id')
                            ->whereIn('article_categories.category_id', $this->descendants->pluck('id')->push($this->id));
    }

    /**
     * Parent relationship
     */
    public function parent() {
        return $this->belongsTo(\MrJohnMain\Nina\Models\Category::class, 'parent_id');
    }

    /**
     * Child relationship
     */
    public function children() {
        return $this->hasMany(\MrJohnMain\Nina\Models\Category::class, 'parent_id');
    }

    /**
     * Product child relationship
     */
    public function productChildren() {
        return $this->children()->product()->active();
    }

    /**
     * Article child relationship
     */
    public function articleChildren() {
        return $this->children()->product()->active();
    }

    /**
     * Post child relationship
     */
    public function postChildren() {
        return $this->children()->product()->active();
    }

    /**
     * Get all the categories in the hierarchy above this site
     * @return \Collection
     */
    public function getParentsAttribute() {
        $hierarchy = collect([]);

        if($parent = $this->parent) {
            $hierarchy->prepend($parent);

            while($parent) {
                if($parent = $parent->parent)
                    $hierarchy->prepend($parent);
            }
        }

        return $hierarchy;
    }

    /**
     * Get all the categories in the hierarchy below this site
     * @param string [$type=product] Category type
     * @return \Collection
     */
    public function descendantsForType($type = 'product') {
        if(!in_array($type, ['product', 'post', 'article']))
            return collect([]);

        return $this->children->where($type, true)->map(function($child) use ($type) {
            return $child->descendantsForType($type)->prepend($child);
        })->flatten()->keyBy('id');
    }

    /**
     * Get all the categories in the hierarchy below this site
     * @return \Collection
     */
    public function getDescendantsAttribute() {
        return $this->children->map(function($child) {
            return $child->descendants->prepend($child);
        })->flatten()->keyBy('id');
    }

    /**
     * Get all the categories in the hierarchy below this site
     * @return \Collection
     */
    public function getHierarchicalDescendantsAttribute() {
        return $this->children->map(function($child) {
            return ['record' => $child, 'children' => $child->descendants];
        });
    }

    /**
     * Get all the categories in the hierarchy below this site
     * @return \Collection
     */
    public function getHierarchicalNameAttribute() {
        return $this->parents->push($this)->pluck('name')->implode(' - ');
    }

    /**
     * Get the category path
     * @return \Collection
     */
    public function getPathAttribute() {
        return $this->parents->push($this)->pluck('reference')->implode('/');
    }

    /**
     * Check if article category
     * @return boolean
     */
    public function isArticle() {
        return $this->articles;
    }

    /**
     * Check if product category
     * @return boolean
     */
    public function isProduct() {
        return $this->products;
    }

    /**
     * Check if post category
     * @return boolean
     */
    public function isPost() {
        return $this->posts;
    }
}
