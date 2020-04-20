<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin\Product;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class OptionController extends \MrJohnMain\Nina\Http\Controllers\Controller
{
    /**
     * Show the product option listing.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request, $id)
    {
        if($product = \App\Product::find($id)) {
            return view('admin.product.option.index')
                        ->with('title', 'Product Options')
                        ->with('product', $product);
        }

        abort(404);
    }

    /**
     * Create new product option
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function create(Request $request, $id)
    {
        if(is_numeric($id))
            $product = \App\Product::find($id);
        else {
            $product = new \App\Product();
            $product->id = $id;
        }

        return view('admin.product.option.create')
                    ->with('product', $product)
                    ->with('product_option', new \App\ProductOption())
                    ->with('index', $request->index ?: 0);
    }

    /**
     * Edit product option
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function edit(Request $request, $product_id, $product_option_id)
    {
        if($product = \App\Product::find($id)) {

            if($product_option = $product->options()->where('product_options.id', $product_option_id)->first()) {

                return view('admin.product.option.edit')
                            ->with('product', $product)
                            ->with('product_option', $product_option)
                            ->with('index', $request->index ?: 0);
            }
        }

        abort(404);
    }
}
