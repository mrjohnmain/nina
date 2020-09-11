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
                            ->whereIn('product_categories.category_id', $this->descendants->pluck('id')->push($this->id))
                            ->groupBy('products.id');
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
        return $this->posts()->live();
    }

    /**
     * Display hierarchical post relationship
     */
    public function displayPostsHierarchy() {
        return Post::live()->select('posts.*')
                            ->join('post_categories', 'post_categories.post_id', '=', 'posts.id')
                            ->whereIn('post_categories.category_id', $this->descendants->pluck('id')->push($this->id))
                            ->groupBy('posts.id');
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
        return $this->articles()->live();
    }

    /**
     * Display hierarchical article relationship
     */
    public function displayArticlesHierarchy() {
        return Article::live()->select('articles.*')
                            ->join('article_categories', 'article_categories.article_id', '=', 'articles.id')
                            ->whereIn('article_categories.category_id', $this->descendants->pluck('id')->push($this->id))
                            ->groupBy('articles.id');
    }

    /**
     * Display records relationship
     * @param string $type Type
     */
    public function displayRecords($type) {
        switch ($type) {
            case 'product':
                return $this->displayProducts();

            case 'article':
                return $this->displayArticles();

            case 'post':
            default:
                return $this->displayPosts();
        }
    }

    /**
     * Display records relationship
     * @param string $type Type
     */
    public function displayRecordsHierarchy($type) {
        switch ($type) {
            case 'product':
                return $this->displayProductsHierarchy();

            case 'article':
                return $this->displayArticlesHierarchy();

            case 'post':
            default:
                return $this->displayPostsHierarchy();
        }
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
    public function getCanViewAttribute() {
        if(!$this->registered)
            return true;

        if(\Auth::check()) {
            return (\Auth::user()->isAdmin() || \Auth::user()->all_categories || \Auth::user()->hasCategory($this));
        }

        return false;
    }

    /**
     * Count collatoral in this and descendants
     * @param string [$type=null] Category type
     * @return integer
     */
    public function collatoralCount($type, $force = false) {
        if($force) {
            switch($type) {
                case 'product':
                    return $this->displayProductsHierarchy()->get()->count();
                case 'post':
                    return $this->displayPostsHierarchy()->get()->count();
                case 'article':
                    return $this->displayArticlesHierarchy()->get()->count();
            }

            return 0;
        }

        switch($type) {
            case 'product':
                return $this->product_count;
            case 'post':
                return $this->post_count;
            case 'article':
                return $this->article_count;
        }

        return 0;
    }

    /**
     * Check for collatoral
     * @param string [$type=null] Category type
     * @return boolean
     */
    public function hasCollatoral($type) {
        return $this->collatoralCount($type) > 0;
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
                if(!$child->can_view)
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
        
        $hierarchical_name = $this->parents->push($this)->pluck('name')->implode(' | ');

        $data = [
                    'hierarchical_name' => $hierarchical_name,
                    'product_count' => $this->collatoralCount('product', true),
                    'post_count' => $this->collatoralCount('post', true),
                    'article_count' => $this->collatoralCount('article', true)
                ];

        \DB::table('categories')->where('id', $this->id)->update($data);

        foreach($this->children as $child) {
            $child->cache();
        }
    }

}
