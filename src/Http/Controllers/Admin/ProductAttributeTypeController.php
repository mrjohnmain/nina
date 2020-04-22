<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

use MrJohnMain\Nina\Models\ProductAttributeType;
use MrJohnMain\Nina\Http\Requests\ProductAttributeType as ProductAttributeTypeRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProductAttributeTypeController extends \MrJohnMain\Nina\Http\Controllers\Controller
{
    /**
     * Show the product dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        return view('nina::admin.product.index')
                    ->with('title', 'Product Attribute Types')
                    ->with('product_attribute_types', ProductAttributeType::active()->orderBy('name', 'asc')->get());
    }
    /**
     * Show the product list.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function list()
    {
        return view('nina::admin.product.list')
                    ->with('product_attribute_types', ProductAttributeType::active()->orderBy('name', 'asc')->get());
    }

    /**
     * Create a record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function create(Request $request)
    {
        return view('nina::admin.product.create')
                    ->with('title', 'Create New Product Attribute Type')
                    ->with('product_attribute_type', new \MrJohnMain\Nina\Models\ProductAttributeType);
    }

    /**
     * Store a record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function store(ProductRequest $request)
    {
        if($product_attribute_type = ProductAttributeType::create($request->all())) {
            return $this->sendSuccess('The Product Attribute Type has been created');
        }

        abort(404);
    }

    /**
     * Show the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function show(Request $request, $product_attribute_type_id)
    {
        if($product_attribute_type = ProductAttributeType::find($product_attribute_type_id)) {
            return view('nina::admin.product.show')
                        ->with('title', 'Editing ' . $product_attribute_type->name)
                        ->with('product_attribute_type', $product_attribute_type);
        }

        abort(404);
    }

    /**
     * Edit the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function edit(Request $request, $product_attribute_type_id)
    {
        if($product_attribute_type = ProductAttributeType::find($product_attribute_type_id)) {
            return view('nina::admin.product.edit')
                        ->with('title', 'Editing ' . $product_attribute_type->name)
                        ->with('product', $product_attribute_type);
        }

        abort(404);
    }

    /**
     * Update the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function update(ProductRequest $request, $product_attribute_type_id)
    {
        if($product_attribute_type = ProductAttributeType::find($product_attribute_type_id)) {

            if($product_attribute_type->update($request->all())) {

                return $this->sendSuccess('The Product Attribute Type has been updated');
            }

            return $this->sendFailure();
        }

        abort(404);
    }

    /**
     * Delete the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function destroy(Request $request, $product_attribute_type_id)
    {
        if($product_attribute_type = ProductAttributeType::find($product_attribute_type_id)) {
            $product_attribute_type->delete();

            return $this->sendSuccess('The Product Attribute Type has been deleted');
        }

        abort(404);
    }
}
