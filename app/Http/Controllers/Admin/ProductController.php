<?php

namespace App\Http\Controllers\Admin;

use App\Product;
use App\Http\Requests\Product as ProductRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProductController extends \App\Http\Controllers\Controller
{
    /**
     * Show the product dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        return view('admin.product.index')
                    ->with('title', 'Products')
                    ->with('products', Product::active()->orderBy('name', 'asc')->get());
    }
    /**
     * Show the product list.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function list()
    {
        return view('admin.product.list')
                    ->with('products', Product::active()->orderBy('name', 'asc')->get());
    }

    /**
     * Create a record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function create(Request $request)
    {
        return view('admin.product.create')
                    ->with('title', 'Create New Product')
                    ->with('product', new \App\Product);
    }

    /**
     * Store a record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function store(ProductRequest $request)
    {
        if($product = Product::create($request->all())) {
            $product->categories()->sync($request->category_id ?: []);
            $product->saveAttributes($request->only(['product_attribute_id', 'product_attribute_type_id', 'product_attribute_content', 'product_attribute_active', 'product_attribute_delete']));
            $product->saveOptions($request->only(['product_option_id', 'product_option_type_id', 'product_option_quantity', 'product_option_cost', 'product_option_content', 'product_option_active', 'product_option_delete', 'image', 'image_delete']));
            $product->saveImages($request->only(['image', 'image_delete']));

            return $this->sendSuccess('The Product has been created');
        }

        abort(404);
    }

    /**
     * Show the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function show(Request $request, $product_id)
    {
        if($product = Product::find($product_id)) {
            return view('admin.product.show')
                        ->with('title', 'Editing ' . $product->name)
                        ->with('product', $product);
        }

        abort(404);
    }

    /**
     * Edit the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function edit(Request $request, $product_id)
    {
        if($product = Product::find($product_id)) {
            return view('admin.product.edit')
                        ->with('title', 'Editing ' . $product->name)
                        ->with('product', $product);
        }

        abort(404);
    }

    /**
     * Update the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function update(ProductRequest $request, $product_id)
    {
        if($product = Product::find($product_id)) {

            if($product->update($request->all())) {
                $product->categories()->sync($request->category_id ?: []);
                $product->saveAttributes($request->only(['product_attribute_id', 'product_attribute_type_id', 'product_attribute_content', 'product_attribute_active', 'product_attribute_delete']));
                $product->saveOptions($request->only(['product_option_id', 'product_option_type_id', 'product_option_quantity', 'product_option_cost', 'product_option_content', 'product_option_active', 'product_option_delete', 'image', 'image_delete']));
                $product->saveImages($request->only(['image', 'image_delete']));

                return $this->sendSuccess('The Product has been updated');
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
    public function destroy(Request $request, $product_id)
    {
        if($product = Product::find($product_id)) {
            $product->delete();

            return $this->sendSuccess('The Product has been deleted');
        }

        abort(404);
    }
}
