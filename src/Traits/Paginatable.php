<?php

namespace MrJohnMain\Nina\Traits;

use Illuminate\Support\Collection;
use Illuminate\Pagination\Paginator;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
trait Paginatable {

    /**
     * Get shuffled products
     * @param mixed  $items
     * @return \Collection
     */
    protected function randomise() {

        if(session()->has('seed'))
            $seed = session('seed');
        else {
            $seed = rand(1, 100);
            session()->put('seed', $seed);
        }

        mt_srand($seed);

        $records = forward_static_call(['\MrJohnMain\Nina\Models\\' . ucwords($this->type), 'visible'])->get();

        $range = range(0, $records->count() - 1);
        shuffle($range);

        return collect($range)->map(function($index) use ($records) { //assuming that shuffle uses the rand seed...
            return $records[$index];
        });

    }

    protected function paginate($items, int $current_page = null, int $per_page = null, array $options = []) {

        if($items instanceof Collection) {
            //Assume already sorted as required
            return $this->paginateCollection($items, $per_page, $current_page, $options);
        }

        if(!$per_page)
            $per_page = config('nina.display.' . $this->type . '.pagination.per-page', 10);

        $sort_order = config('nina.display.' . $this->type . '.pagination.order', 'default');

        switch($sort_order) {

            case 'date':
                return $items->orderBy('published_at', 'desc')->paginate($per_page);

            case 'random':
                return $this->paginateCollection($this->randomise());

            case 'alphabetical':
                return $items->orderBy('name', 'asc')->paginate($per_page);

            case 'default':
            default:
                return $items->paginate($per_page);

        }

    }

    /**
     * Paginate collection
     *
     * @param Collection $items
     * @param int $per_page
     * @param int|null $page
     * @param array $options (path, query, fragment, pageName)
     * @return LengthAwarePaginator
     */
    protected function paginateCollection(Collection $items, int $per_page = null, int $current_page = null, array $options = [])
    {
        $current_page = $current_page ?: (Paginator::resolveCurrentPage() ?: 1);

        if(!$per_page)
            $per_page = config('nina.display.' . $this->type . '.pagination.per-page', 10);

        return new LengthAwarePaginator($items->forPage($current_page, $per_page), $items->count(), $per_page, $current_page, $options);
    }
}
