<?php

namespace MrJohnMain\Nina\Observers;

use MrJohnMain\Nina\Models\Base;
use MrJohnMain\Nina\Models\Category;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class CategorisableObserver
{
    /**
     * Handle the record "saved" event.
     *
     * @param  \MrJohnMain\Nina\Models\Base  $record
     * @return void
     */
    public function saved(Base $record)
    {
        if(!request()->admin && !app()->runningInConsole()) {
            return;
        }

        if(!request()->category_id) {
            return;
        }

        $request_category_ids = array_filter(request()->category_id) ?: [];

        $category_ids = $record->categories()->pluck('categories.id')->merge($request_category_ids)->unique();

        $record->categories()->sync($request_category_ids);

        foreach ($category_ids as $category_id) {
            if($category = Category::find($category_id))
                \MrJohnMain\Nina\Jobs\Cache\Recache::dispatch($category);
        }
    }
}
