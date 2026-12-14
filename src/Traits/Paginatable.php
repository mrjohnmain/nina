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
     * The record type whose nina.display settings apply, such as product. A controller's type is
     * otherwise only known, capitalised, once something has asked for it
     * @return string
     */
    protected function paginationType() {
        return strtolower($this->type ?: $this->getBaseName());
    }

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

        $records = forward_static_call(['\MrJohnMain\Nina\Models\\' . ucwords($this->paginationType()), 'visible'])->get();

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
            $per_page = config('nina.display.' . $this->paginationType() . '.pagination.per-page', 10);

        // Narrowed by whatever filters the visitor has chosen, which the page links keep
        $items = \MrJohnMain\Nina\Library\Filters::apply($items, $this->paginationType());

        $sort_order = config('nina.display.' . $this->paginationType() . '.pagination.order', 'default');

        switch($sort_order) {

            case 'date':
                return $items->orderBy('published_at', 'desc')->paginate($per_page)->withQueryString();

            case 'random':
                return $this->paginateCollection($this->randomise());

            case 'alphabetical':
                return $items->orderBy('name', 'asc')->paginate($per_page)->withQueryString();

            case 'default':
            default:
                return $items->paginate($per_page)->withQueryString();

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
            $per_page = config('nina.display.' . $this->paginationType() . '.pagination.per-page', 10);

        return new LengthAwarePaginator($items->forPage($current_page, $per_page), $items->count(), $per_page, $current_page, $options);
    }
}
