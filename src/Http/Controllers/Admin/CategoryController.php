<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

use Illuminate\Http\Request;
use MrJohnMain\Nina\Models\Category;

class CategoryController extends Controller
{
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