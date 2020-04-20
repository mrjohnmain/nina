<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin\Product;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AttributeController extends \MrJohnMain\Nina\Http\Controllers\Controller
{
    /**
     * Show the product attribute listing.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request, $id)
    {
        if($product = \App\Product::find($id)) {
            return view('admin.product.attribute.index')
                        ->with('title', 'Product Attributes')
                        ->with('product', $product);
        }

        abort(404);
    }

    /**
     * Create new product attribute
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function create(Request $request, $id)
    {
        $product = is_numeric($id) ? \App\Product::find($id) : null;

        return view('admin.product.attribute.create')
                    ->with('product', $product)
                    ->with('product_attribute', new \App\ProductAttribute())
                    ->with('index', $request->index ?: 0);
    }

    /**
     * Edit product attribute
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function edit(Request $request, $product_id, $product_attribute_id)
    {
        if($product = \App\Product::find($id)) {

            if($product_attribute = $product->attributes()->where('product_attributes.id', $product_attribute_id)->first()) {

                return view('admin.product.attribute.edit')
                            ->with('product', $product)
                            ->with('product_attribute', $product_attribute)
                            ->with('index', $request->index ?: 0);
            }
        }

        abort(404);
    }
}
