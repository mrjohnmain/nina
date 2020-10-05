<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

use Illuminate\Http\Request;
use MrJohnMain\Nina\Models\Product;

class ProductController extends Controller
{
    /**
     * Get query for datatables selection
     * @return \Collection
     */
    protected function query() {
        return Product::select('products.*')
                            ->leftJoin('product_categories', 'product_categories.product_id', '=', 'products.id')
                            ->leftJoin('categories', 'product_categories.category_id', '=', 'categories.id');
    }

    /**
     * Get datatables
     * @return \Collection
     */
    public function data(Request $request) {
        return $this->datatables()
                        ->addColumn('thumbnail', function($product) {
                            return route('product.thumbnail', $product->id);
                        })
                        ->orderColumn('thumbnail', function ($query, $order) {
                             $query->orderBy('products.name', $order);
                        })
                        ->addColumn('categories', function($product) {
                            return $product->categories->pluck('hierarchical_name')->all();
                        })
                        ->orderColumn('categories', function ($query, $order) {
                             $query->orderBy('categories.name', $order);
                        })
                        ->toJson();
    }
}