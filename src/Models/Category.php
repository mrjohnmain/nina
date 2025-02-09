<?php

namespace MrJohnMain\Nina\Models;

use MrJohnMain\Nina\Observers\CategoryObserver;
use Stancl\Tenancy\Database\Concerns\BelongsToTenant;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
#[ObservedBy([CategoryObserver::class])]
class Category extends Base
{
    use BelongsToTenant;
    use \MrJohnMain\Nina\Traits\Active;
    use \MrJohnMain\Nina\Traits\Editable;
    use \MrJohnMain\Nina\Traits\Orderable;
    use \MrJohnMain\Nina\Traits\Sequenced;
    use \MrJohnMain\Nina\Traits\Contentable;
    use \Illuminate\Database\Eloquent\SoftDeletes;

    public $nested;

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

    /*
     * User relationship
     */
    public function users() {
        return $this->belongsToMany(User::class, 'registration_token_categories');
    }

    /*
     * Registration token relationship
     */
    public function registrationTokens() {
        return $this->belongsToMany(RegistrationToken::class, 'registration_token_categories');
    }

    /**
     * Product relationship
     */
    public function products() {
        return $this->belongsToMany(\MrJohnMain\Nina\Models\Product::class, 'product_categories');
    }

    /**
     * Live product relationship
     */
    public function liveProducts() {
        return $this->products()->live();
    }

    /**
     * Visible product relationship
     */
    public function visibleProducts() {
        return $this->products()->visible();
    }

    /*
     * Unregistered product relationship
     */
    public function unregisteredProducts() {
        return $this->products()->unregistered();
    }

    /*
     * Registered product relationship
     */
    public function registeredProducts() {
        return $this->products()->registered();
    }

    /**
     * Hierarchical product relationship
     */
    public function productsHierarchy($distinct = true) {
        $query = Product::select('products.*')
                            ->join('product_categories', 'product_categories.product_id', '=', 'products.id')
                            ->whereIn('product_categories.category_id', $this->descendants->pluck('id')->push($this->id));

        return $distinct ? $query->distinct() : $query;
    }

    /**
     * Live hierarchical product relationship
     */
    public function liveProductsHierarchy($distinct = true) {
        $query = Product::live()->select('products.*')
                            ->join('product_categories', 'product_categories.product_id', '=', 'products.id')
                            ->whereIn('product_categories.category_id', $this->descendants->pluck('id')->push($this->id));

        return $distinct ? $query->distinct() : $query;
    }

    /**
     * Visible hierarchical product relationship
     */
    public function visibleProductsHierarchy($distinct = true) {
        $query = Product::visible()->select('products.*')
                            ->join('product_categories', 'product_categories.product_id', '=', 'products.id')
                            ->whereIn('product_categories.category_id', $this->descendants->pluck('id')->push($this->id));

        return $distinct ? $query->distinct() : $query;
    }

    /**
     * Unregistered hierarchical product relationship
     */
    public function unregisteredProductsHierarchy($distinct = true) {
        $query = Product::unregistered()->select('products.*')
                            ->join('product_categories', 'product_categories.product_id', '=', 'products.id')
                            ->whereIn('product_categories.category_id', $this->descendants->pluck('id')->push($this->id));

        return $distinct ? $query->distinct() : $query;
    }

    /**
     * Post relationship
     */
    public function posts() {
        return $this->belongsToMany(\MrJohnMain\Nina\Models\Post::class, 'post_categories');
    }

    /**
     * Live post relationship
     */
    public function livePosts() {
        return $this->posts()->live();
    }

    /**
     * Visible post relationship
     */
    public function visiblePosts() {
        return $this->posts()->visible();
    }

    /*
     * Unregistered post relationship
     */
    public function unregisteredPosts() {
        return $this->posts()->unregistered();
    }

    /*
     * Registered post relationship
     */
    public function registeredPosts() {
        return $this->posts()->registered();
    }

    /**
     * Hierarchical post relationship
     */
    public function postsHierarchy($distinct = true) {
        $query = Post::select('posts.*')
                            ->join('post_categories', 'post_categories.post_id', '=', 'posts.id')
                            ->whereIn('post_categories.category_id', $this->descendants->pluck('id')->push($this->id));

        return $distinct ? $query->distinct() : $query;
    }

    /**
     * Live hierarchical post relationship
     */
    public function livePostsHierarchy($distinct = true) {
        $query = Post::live()->select('posts.*')
                            ->join('post_categories', 'post_categories.post_id', '=', 'posts.id')
                            ->whereIn('post_categories.category_id', $this->descendants->pluck('id')->push($this->id));

        return $distinct ? $query->distinct() : $query;
    }

    /**
     * Visible hierarchical post relationship
     */
    public function visiblePostsHierarchy($distinct = true) {
        $query = Post::visible()->select('posts.*')
                            ->join('post_categories', 'post_categories.post_id', '=', 'posts.id')
                            ->whereIn('post_categories.category_id', $this->descendants->pluck('id')->push($this->id));

        return $distinct ? $query->distinct() : $query;
    }

    /**
     * Unregistered hierarchical post relationship
     */
    public function unregisteredPostsHierarchy($distinct = true) {
        $query = Post::unregistered()->select('posts.*')
                            ->join('post_categories', 'post_categories.post_id', '=', 'posts.id')
                            ->whereIn('post_categories.category_id', $this->descendants->pluck('id')->push($this->id));

        return $distinct ? $query->distinct() : $query;
    }

    /**
     * Article relationship
     */
    public function articles() {
        return $this->belongsToMany(\MrJohnMain\Nina\Models\Article::class, 'article_categories');
    }

    /**
     * Live article relationship
     */
    public function liveArticles() {
        return $this->articles()->live();
    }

    /**
     * Visible article relationship
     */
    public function visibleArticles() {
        return $this->articles()->visible();
    }

    /**
     * Unregsistered article relationship
     */
    public function unregisteredArticles() {
        return $this->articles()->unregistered();
    }

    /**
     * Hierarchical article relationship
     */
    public function articlesHierarchy($distinct = true) {
        $query = Article::select('articles.*')
                            ->join('article_categories', 'article_categories.article_id', '=', 'articles.id')
                            ->whereIn('article_categories.category_id', $this->descendants->pluck('id')->push($this->id));

        return $distinct ? $query->distinct() : $query;
    }

    /**
     * Live hierarchical article relationship
     */
    public function liveArticlesHierarchy($distinct = true) {
        $query = Article::live()->select('articles.*')
                            ->join('article_categories', 'article_categories.article_id', '=', 'articles.id')
                            ->whereIn('article_categories.category_id', $this->descendants->pluck('id')->push($this->id));

        return $distinct ? $query->distinct() : $query;
    }

    /**
     * Visible hierarchical article relationship
     */
    public function visibleArticlesHierarchy($distinct = true) {
        $query = Article::visible()->select('articles.*')
                            ->join('article_categories', 'article_categories.article_id', '=', 'articles.id')
                            ->whereIn('article_categories.category_id', $this->descendants->pluck('id')->push($this->id));

        return $distinct ? $query->distinct() : $query;
    }

    /**
     * Unregistered hierarchical article relationship
     */
    public function unregisteredArticlesHierarchy($distinct = true) {
        $query = Article::unregistered()->select('articles.*')
                            ->join('article_categories', 'article_categories.article_id', '=', 'articles.id')
                            ->whereIn('article_categories.category_id', $this->descendants->pluck('id')->push($this->id));

        return $distinct ? $query->distinct() : $query;
    }

    /**
     * Display records relationship
     * @param string $type Type
     */
    public function visibleRecords($type) {
        switch ($type) {
            case 'product':
                return $this->visibleProducts();

            case 'article':
                return $this->visibleArticles();

            case 'post':
            default:
                return $this->visiblePosts();
        }
    }

    /**
     * Display records relationship
     * @param string $type Type
     */
    public function visibleRecordsHierarchy($type) {
        switch ($type) {
            case 'product':
                return $this->visibleProductsHierarchy();

            case 'article':
                return $this->visibleArticlesHierarchy();

            case 'post':
            default:
                return $this->visiblePostsHierarchy();
        }
    }

    /**
     * Display records relationship
     * @param string $type Type
     */
    public function liveRecords($type) {
        switch ($type) {
            case 'product':
                return $this->liveProducts();

            case 'article':
                return $this->liveArticles();

            case 'post':
            default:
                return $this->livePosts();
        }
    }

    /**
     * Display records relationship
     * @param string $type Type
     */
    public function liveRecordsHierarchy($type) {
        switch ($type) {
            case 'product':
                return $this->liveProductsHierarchy();

            case 'article':
                return $this->liveArticlesHierarchy();

            case 'post':
            default:
                return $this->livePostsHierarchy();
        }
    }
    /**
     * Unregistered records relationship
     * @param string $type Type
     */
    public function unregisteredRecords($type) {
        if($this->registered || $this->has_registered_parent) 
            return $this->products()->whereNull('id'); //Effectively just a dummy query that will never produce records

        switch ($type) {
            case 'product':
                return $this->unregisteredProducts();

            case 'article':
                return $this->unregisteredArticles();

            case 'post':
            default:
                return $this->unregisteredPosts();
        }
    }

    /**
     * Unregistered records relationship
     * @param string $type Type
     */
    public function unregisteredRecordsHierarchy($type) {
        if($this->registered || $this->has_registered_parent) 
            return $this->products()->whereNull('id'); //Effectively just a dummy query that will never produce records

        switch ($type) {
            case 'product':
                return $this->unregisteredProductsHierarchy();

            case 'article':
                return $this->unregisteredArticlesHierarchy();

            case 'post':
            default:
                return $this->unregisteredPostsHierarchy();
        }
    }

    /**
     * Parent relationship
     */
    public function parent() {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    /**
     * Child relationship
     */
    public function children() {
        return $this->hasMany(Category::class, 'parent_id');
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
        return $this->children()->article()->active();
    }

    /**
     * Post child relationship
     */
    public function postChildren() {
        return $this->children()->post()->active();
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
     * Check if has registered parents
     * @return boolean
     */
    public function getHasRegisteredParentAttribute() {
        foreach($this->parents as $parent) {
            if($parent->registered)
                return true;
        }

        return false;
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

    /**
     * Check if type
     * @return boolean
     */
    public function isType($type) {
        $type = \Str::plural($type);
        return $this->$type;
    }

    /**
     * Check if we can view
     * @return boolean
     */
    public function getIsVisibleAttribute() {
        if(!$this->registered)
            return true;

        if(\Auth::check()) {
            return (\Auth::user()->isAdmin() || \Auth::user()->all_categories || \Auth::user()->hasCategory($this));
        }

        return false;
    }

    /**
     * Check for collatoral
     * @param string [$type=null] Category type
     * @return boolean
     */
    public function hasCollatoral($type) {

        switch($type) {
            case 'product':
                return $this->product_count > 0;
            case 'post':
                return $this->post_count > 0;
            case 'article':
                return $this->article_count > 0;
        }

        return false;
    }

    /**
     * Get all the categories in the hierarchy below this site
     * @param string [$type=null] Category type
     * @return \Collection
     */
    public function hierarchicalDescendantsForType($type = null, $visible_only = false) {
        if($type && in_array($type, ['product', 'post', 'article']))
            $children = $this->children()->sequenced()->where($type, true)->get();
        else
            $children = $this->children()->sequenced()->get();

        return $children->map(function($child) use ($type, $visible_only) {
            if($visible_only) {
                if(!$child->is_visible)
                    return false;

                if(!$child->hasCollatoral($type))
                    return false;
            }

            $child->nested = $child->hierarchicalDescendantsForType($type);
            return $child;
        })->filter();
    }

    /**
     * Get all the categories in the hierarchy below this site
     * @param string [$type=null] Category type
     * @return \Collection
     */
    public function visibleHierarchicalDescendantsForType($type = null) {
        return $this->hierarchicalDescendantsForType($type, true);
    }

    /*
     * Cache
     */
    public function cache() {
        $registered = ($this->registered || $this->has_registered_parent);

        $hierarchical_name = $this->parents->push($this)->pluck('name')->implode(' | ');

        $data = [
                    'hierarchical_name' => $hierarchical_name,
                    'product_count' => $this->productsHierarchy(false)->count(),
                    'post_count' => $this->postsHierarchy(false)->count(),
                    'article_count' => $this->articlesHierarchy(false)->count(),
                    'unregistered_live_product_count' => $registered ? 0 : $this->unregisteredProductsHierarchy(false)->count(),
                    'unregistered_live_post_count' => $registered ? 0 : $this->unregisteredPostsHierarchy(false)->count(),
                    'unregistered_live_article_count' => $registered ? 0 : $this->unregisteredArticlesHierarchy(false)->count(),
                    'registered_live_product_count' => $this->liveProductsHierarchy(false)->count(),
                    'registered_live_post_count' => $this->livePostsHierarchy(false)->count(),
                    'registered_live_article_count' => $this->liveArticlesHierarchy(false)->count(),
                ];

        static::withoutEvents(function() use ($data) {
            $this->update($data);
        });

        foreach($this->children as $child) {
            $child->cache();
        }
    }

}
