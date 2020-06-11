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

    /**
     * Get the product / category path
     * @return \Collection
     */
    public function getPathAttribute() {
        if($category = $this->displayCategories()->first())
            return $category->path . '/' . $this->reference;

        return $this->reference;
    }

    /*
     * Check if has category
     * @param \MrJohnMain\Nina\Models\Category $category Category
     * @return boolean
     */
    public function hasCategory($category) {
        return $this->categories()->pluck('categories.id')->contains($category->id);
    }
}
