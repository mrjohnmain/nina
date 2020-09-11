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
            return $category->can_view;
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
        return $this->type . '/category/' . $this->path;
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
     * Check if can view
     * @return boolean
     */
    public function getCanViewAttribute() {
        if(\Auth::check() && \Auth::user()->isAdmin())
            return true;

        if(!$this->active)
            return false;

        foreach($this->displayCategories as $category) {
            if(!$category->can_view)
                return false;
        }

        return true;
    }

    /*
     * Check if registered only
     * @return boolean
     */
    public function isRegisteredOnly() {
        if(!$this->active || $this->registered)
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
        $this->update(['registered_only' => $this->isRegisteredOnly()]);

        foreach($this->categories as $category) {
            $category->cache();
        }
    }
}
