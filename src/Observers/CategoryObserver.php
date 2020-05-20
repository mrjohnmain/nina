<?php

namespace MrJohnMain\Nina\Observers;

use MrJohnMain\Nina\Models\Category;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class CategoryObserver
{
    /**
     * Handle the category "saving" event.
     *
     * @param  \MrJohnMain\Nina\Models\Category  $category
     * @return void
     */
    public function saving(Category $category)
    {
        if(!$category->parent_id)
            $category->parent_id = null;
    }

    /**
     * Handle the category "created" event.
     *
     * @param  \MrJohnMain\Nina\Models\Category  $category
     * @return void
     */
    public function created(Category $category)
    {
        //
    }

    /**
     * Handle the category "updated" event.
     *
     * @param  \MrJohnMain\Nina\Models\Category  $category
     * @return void
     */
    public function updated(Category $category)
    {
        
    }

    /**
     * Handle the category "deleted" event.
     *
     * @param  \MrJohnMain\Nina\Models\Category  $category
     * @return void
     */
    public function deleted(Category $category)
    {
        //
    }

    /**
     * Handle the category "restored" event.
     *
     * @param  \MrJohnMain\Nina\Models\Category  $category
     * @return void
     */
    public function restored(Category $category)
    {
        //
    }

    /**
     * Handle the category "force deleted" event.
     *
     * @param  \MrJohnMain\Nina\Models\Category  $category
     * @return void
     */
    public function forceDeleted(Category $category)
    {
        //
    }
}
