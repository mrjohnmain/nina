<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

use MrJohnMain\Nina\Models\ProductOptionType;
use MrJohnMain\Nina\Http\Requests\ProductOptionType as ProductOptionTypeRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProductOptionTypeController extends \MrJohnMain\Nina\Http\Controllers\Controller
{
    /**
     * Show the product dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        return view('nina::admin.product.index')
                    ->with('title', 'Product Option Types')
                    ->with('product_option_types', ProductOptionType::active()->orderBy('name', 'asc')->get());
    }
    /**
     * Show the product list.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function list()
    {
        return view('nina::admin.product.list')
                    ->with('product_option_types', ProductOptionType::active()->orderBy('name', 'asc')->get());
    }

    /**
     * Create a record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function create(Request $request)
    {
        return view('nina::admin.product.create')
                    ->with('title', 'Create New Product Option Type')
                    ->with('product_option_type', new \MrJohnMain\Nina\Models\ProductOptionType);
    }

    /**
     * Store a record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function store(ProductRequest $request)
    {
        if($product_option_type = ProductOptionType::create($request->all())) {
            return $this->sendSuccess('The Product Option Type has been created');
        }

        abort(404);
    }

    /**
     * Show the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function show(Request $request, $product_option_type_id)
    {
        if($product_option_type = ProductOptionType::find($product_option_type_id)) {
            return view('nina::admin.product.show')
                        ->with('title', 'Editing ' . $product_option_type->name)
                        ->with('product_option_type', $product_option_type);
        }

        abort(404);
    }

    /**
     * Edit the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function edit(Request $request, $product_option_type_id)
    {
        if($product_option_type = ProductOptionType::find($product_option_type_id)) {
            return view('nina::admin.product.edit')
                        ->with('title', 'Editing ' . $product_option_type->name)
                        ->with('product', $product_option_type);
        }

        abort(404);
    }

    /**
     * Update the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function update(ProductRequest $request, $product_option_type_id)
    {
        if($product_option_type = ProductOptionType::find($product_option_type_id)) {

            if($product_option_type->update($request->all())) {

                return $this->sendSuccess('The Product Option Type has been updated');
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
    public function destroy(Request $request, $product_option_type_id)
    {
        if($product_option_type = ProductOptionType::find($product_option_type_id)) {
            $product_option_type->delete();

            return $this->sendSuccess('The Product Option Type has been deleted');
        }

        abort(404);
    }
}
