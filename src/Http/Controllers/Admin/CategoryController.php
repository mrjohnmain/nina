<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

use Illuminate\Http\Request;
use MrJohnMain\Nina\Models\Category;

class CategoryController extends Controller
{
    /**
     * Get query for datatables selection
     * @return \Collection
     */
    protected function query() {
        return Category::select('categories.*')
                            ->leftJoin('categories as parent_category', 'parent_category.id', '=', 'categories.parent_id');
    }

    /**
     * Get datatables
     * @return \Collection
     */
    public function data(Request $request) {
        return $this->datatables()
                        ->addColumn('parent', function($category) {
                            return $category->parent ? $category->parent->hierarchical_name : '';
                        })
                        ->orderColumn('parent', function ($query, $order) {
                             $query->orderBy('parent_category.hierarchical_name', $order);
                        })
                        ->toJson();
    }

    /**
     * Display selector
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function select(Request $request, $type)
    {
        return view('nina::admin.category.select')
                    ->with('category', null)
                    ->with('type', $type);
    }

    /**
     * Resync
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function resync(Request $request)
    {
        Category::get()->each(function($category) {
            \MrJohnMain\Nina\Helpers\Cache::category($category);
        });

        return $this->sendSuccess('The Categories have been resynced');
    }
}