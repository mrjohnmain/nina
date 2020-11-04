<?php

namespace MrJohnMain\Nina\Traits;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
trait Categorisable {

    /*
     * Display category relationship
     */
    public function displayCategories() {
        return $this->categories()->active();
    }

    /*
     * Visible categories
     * @return \Collection
     */
    public function getVisibleCategoriesAttribute() {
        return $this->displayCategories->filter(function($category) {
            return $category->is_visible;
        });
    }

    /*
     * Display category relationship
     */
    public function getCategoryAttribute() {
        return $this->displayCategories()->first();
    }

    /**
     * Get the record / category path
     * @return \Collection
     */
    public function getPathAttribute() {
        if($category = $this->displayCategories()->first())
            return $category->path . '/' . $this->reference;

        return $this->reference;
    }

    /**
     * Get the category hierarchy
     * @return \Collection
     */
    public function getCategoryHierarchyAttribute() {
        if($category = $this->displayCategories()->first()) {
            return $category->parents->push($category);
        }

        return collect([]);
    }

    /**
     * Get the record / category url
     * @return \Collection
     */
    public function getCategoryUrlAttribute() {
        return $this->path;
    }

    /*
     * Check if has category
     * @param \MrJohnMain\Nina\Models\Category $category Category
     * @return boolean
     */
    public function hasCategory($category) {
        return $this->categories()->pluck('categories.id')->contains($category->id);
    }

    /*
     * Check if visible
     * @return boolean
     */
    public function getVisibleAttribute() {
        if(\Auth::check()) {
            
            if(\Auth::user()->isAdmin())
                return true;

            if(!$this->active)
                return false;

            foreach($this->displayCategories as $category) {
                if(!$category->is_visible)
                    return false;
            }
        }

        return $this->active && !$this->registered_only;
    }

    /*
     * Check if registered only
     * @return boolean
     */
    public function isRegisteredOnly() {
        if($this->registered)
            return true;

        foreach($this->category_hierarchy as $category) {
            if($category->registered)
                return true;
        }

        return false;
    }

    /*
     * Cache
     */
    public function cache() {

        static::withoutEvents(function() {
            $this->update(['registered_only' => $this->isRegisteredOnly()]);
        });

        foreach($this->categories as $category) {
            $category->cache();
        }
    }
}
