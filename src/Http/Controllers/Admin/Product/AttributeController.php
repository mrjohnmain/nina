<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin\Product;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AttributeController extends \MrJohnMain\Nina\Http\Controllers\Controller
{
    /**
     * Create new product attribute
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function create(Request $request, $id)
    {
        $product = is_numeric($id) ? \MrJohnMain\Nina\Models\Product::find($id) : null;

        return view('nina::admin.product.attribute.edit')
                    ->with('product', $product)
                    ->with('product_attribute', new \MrJohnMain\Nina\Models\ProductAttribute())
                    ->with('index', $request->index ?: 0);
    }

    /**
     * Edit product attribute
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function edit(Request $request, $product_id, $product_attribute_id)
    {
        if($product = \MrJohnMain\Nina\Models\Product::find($product_id)) {

            if($product_attribute = $product->attributes()->where('product_attributes.id', $product_attribute_id)->first()) {

                return view('nina::admin.product.attribute.edit')
                            ->with('product', $product)
                            ->with('product_attribute', $product_attribute)
                            ->with('index', $request->index ?: 0);
            }
        }

        abort(404);
    }
}
