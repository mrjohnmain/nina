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
                            ->leftJoin('categories', 'product_categories.category_id', '=', 'categories.id')
                            ->groupBy('products.id')
                            ->get();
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