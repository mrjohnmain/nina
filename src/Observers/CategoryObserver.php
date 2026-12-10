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
        if(!$category->parent_id) {
            $category->parent_id = null;
        }

        if($category->exists && $category->parent_id && in_array($category->parent_id, $category->subtreeIds())) {
            throw \Illuminate\Validation\ValidationException::withMessages(['parent_id' => 'A category cannot sit below itself']);
        }
    }

    /**
     * Handle the category "saved" event.
     *
     * @param  \MrJohnMain\Nina\Models\Category  $category
     * @return void
     */
    public function saved(Category $category)
    {
        \MrJohnMain\Nina\Jobs\Cache\Recache::dispatch($category);
    }

    /**
     * Handle the category "deleted" event.
     *
     * @param  \MrJohnMain\Nina\Models\Category  $category
     * @return void
     */
    public function deleted(Category $category)
    {
        Category::refreshRegisteredFlags();

        if($category->parent) {
            \MrJohnMain\Nina\Jobs\Cache\Recache::dispatch($category->parent);
        }
    }
}
