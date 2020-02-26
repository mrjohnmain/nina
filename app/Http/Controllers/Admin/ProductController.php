<?php

namespace App\Http\Controllers\Admin;

use App\Product;
use App\Http\Requests\Product as ProductRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProductController extends \App\Http\Controllers\Controller
{
    /**
     * Show the FAQ dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        return view('admin.product.index')
                    ->with('title', 'Products')
                    ->with('categories', Product::active()->orderBy('sequence', 'asc')->get());
    }

    /**
     * Create a record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function create(Request $request)
    {
        return view('admin.product.create')
                    ->with('title', 'Create New Product');
    }

    /**
     * Store a record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function store(ProductRequest $request)
    {
        if($product = Product::create($request->all()))
            return $this->sendSuccess('The Product has been created');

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

            if($product->update($request->all()))
                return $this->sendSuccess('The Product has been updated');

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
