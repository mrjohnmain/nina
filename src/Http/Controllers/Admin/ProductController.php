<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function data(Request $request) {
        return $this->datatables()
                        ->addColumn('thumbnail', function($product) {
                            return route('product.thumbnail', $product->id);
                        })
                        ->addColumn('categories', function($product) {
                            return $product->categories->pluck('hierarchical_name');
                        })
                        ->toJson();
    }
}