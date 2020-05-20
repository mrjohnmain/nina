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
        return $query->where('products', true);
    }

    /**
     * Scope a query to only include article records.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeArticle($query)
    {
        return $query->where('articles', true);
    }

    /**
     * Scope a query to only include post records.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopePost($query)
    {
        return $query->where('posts', true);
    }

    /**
     * Product relationship
     */
    public function products() {
        return $this->belongsToMany(\MrJohnMain\Nina\Models\Product::class);
    }

    /**
     * Post relationship
     */
    public function posts() {
        return $this->belongsToMany(\MrJohnMain\Nina\Models\Post::class);
    }

    /**
     * Article relationship
     */
    public function articles() {
        return $this->belongsToMany(\MrJohnMain\Nina\Models\Article::class);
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
}
