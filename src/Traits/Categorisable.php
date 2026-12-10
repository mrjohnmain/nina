<?php

namespace MrJohnMain\Nina\Traits;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
trait Categorisable {

    /** Read several times on most pages that show a record */
    protected $first_display_category = false;

    /*
     * The first category to show this under, or null
     * @return \MrJohnMain\Nina\Models\Category|null
     */
    protected function firstDisplayCategory() {
        if($this->first_display_category === false) {
            $this->first_display_category = $this->displayCategories()->first();
        }

        return $this->first_display_category;
    }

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
        return $this->firstDisplayCategory();
    }

    /**
     * Get the record / category path
     * @return \Collection
     */
    public function getPathAttribute() {
        if($category = $this->firstDisplayCategory())
            return $category->path . '/' . $this->reference;

        return $this->reference;
    }

    /**
     * Get the category hierarchy
     * @return \Collection
     */
    public function getCategoryHierarchyAttribute() {
        if($category = $this->firstDisplayCategory()) {
            return $category->parents->push($category);
        }

        return collect([]);
    }

    /**
     * Get the record / category url
     * @return \Collection
     */
    public function getCategoryUrlAttribute() {
        return '/' . $this->type . '/category/' . $this->path;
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
     * Check if registered only, which any registered category is enough to make it
     * @return boolean
     */
    public function isRegisteredOnly() {
        if($this->registered) {
            return true;
        }

        return $this->displayCategories()->get()->contains(fn($category) => $category->registered || $category->has_registered_parent);
    }
}
