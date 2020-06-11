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
     * Handle the category "saved" event.
     *
     * @param  \MrJohnMain\Nina\Models\Category  $category
     * @return void
     */
    public function saved(Category $category)
    {
        $hierarchical_name = $category->parents->push($category)->pluck('name')->implode(' | ');
        \DB::table('categories')->where('id', $category->id)->update(['hierarchical_name' => $hierarchical_name]);

        foreach($category->children as $child) {
            $child->save(); //In order to trigger a refresh of the cached hierarchical name
        }
    }
}
