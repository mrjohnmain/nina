<?php

namespace App;

class Category extends Base
{
    use \Illuminate\Database\Eloquent\SoftDeletes;

    /**
     * Scope a query to only include active records.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    /**
     * Scope a query to only include inactive records.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeInactive($query)
    {
        return $query->where('active', false);
    }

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
     * Scope a query to use sequence
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeSequenced($query)
    {
        return $query->orderBy('sequence', 'asc');
    }

    /**
     * Product relationship
     */
    public function products() {
        return $this->belongsToMany(\App\Product::class);
    }

    /**
     * Parent relationship
     */
    public function parent() {
        return $this->belongsTo(\App\Category::class, 'parent_id');
    }

    /**
     * Child relationship
     */
    public function children() {
        return $this->hasMany(\App\Category::class, 'parent_id');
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
