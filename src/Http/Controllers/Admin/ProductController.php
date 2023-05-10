<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

use Illuminate\Http\Request;
use MrJohnMain\Nina\Models\Product;

class ProductController extends Controller
{

    /**
     * Get datatables
     * @return \Collection
     */
    public function data(Request $request) {
        return $this->datatables()
                        ->addColumn('thumbnail', function($product) {
                            return route('product.thumbnail', $product->id);
                        })
                        ->addColumn('categories', function($product) {
                            return $product->categories->pluck('hierarchical_name')->all();
                        })
                        ->toJson();
    }

    /**
     * Display selector
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function select(Request $request)
    {
        return view('nina::admin.product.select')
                    ->with('related_product', null);
    }
}