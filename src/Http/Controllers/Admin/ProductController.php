<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

use MrJohnMain\Nina\Models\Product;
use MrJohnMain\Nina\Http\Requests\Product as ProductRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProductController extends \MrJohnMain\Nina\Http\Controllers\Controller
{
    /**
     * Show the product dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        return view('nina::admin.product.index')
                    ->with('title', 'Products')
                    ->with('products', Product::orderBy('name', 'asc')->get());
    }

    /**
     * Show the product list.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function list()
    {
        return view('nina::admin.product.list')
                    ->with('products', Product::orderBy('name', 'asc')->get());
    }

    /**
     * Create a record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function create(Request $request)
    {
        return view('nina::admin.product.create')
                    ->with('title', 'Create New Product')
                    ->with('product', new \MrJohnMain\Nina\Models\Product);
    }

    /**
     * Store a record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function store(ProductRequest $request)
    {
        if($product = Product::create($request->all())) {
            $product->categories()->sync(array_filter($request->category_id) ?: []);
            $product->saveAttributes($request);
            $product->saveOptions($request);
            $product->saveImages($request);
            $product->saveFiles($request);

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
            return view('nina::admin.product.show')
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
            return view('nina::admin.product.edit')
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
                $product->categories()->sync(array_filter($request->category_id) ?: []);
                $product->saveAttributes($request);
                $product->saveOptions($request);
                $product->saveImages($request);
                $product->saveFiles($request);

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
