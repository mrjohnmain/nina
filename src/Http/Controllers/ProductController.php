<?php

namespace MrJohnMain\Nina\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use MrJohnMain\Nina\Models\Product;

class ProductController extends Controller
{
    use \MrJohnMain\Nina\Traits\Paginatable;

    /**
     * Product index page
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $view = view()->exists('product.index') ? view('product.index') : view('nina::product.index');

        return $view->with('title', config('nina.sections.product', 'Products'))
                    ->with('products', $this->paginate(Product::visible()));
    }

    /**
     * Show product
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function show(Request $request, $id)
    {
        if(is_numeric($id)) {
            $product = Product::find($id);
        }
        else {
            $product = Product::findByReference($id);
        }

        if($product) {

            if($product->is_visible || ($request->preview && $product->can_preview)) {

                $product->flagViewed();

                $view = view()->exists('product.show') ? view('product.show') : view('nina::product.show');

                return $view->with('title', $product->name)
                            ->with('product', $product)
                            ->with('categories', $product->category_hierarchy);
            }

            abort(403);
        }

        abort(404);
    }

    /**
     * Preview
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function preview(Request $request, $id)
    {
        if(is_numeric($id)) {
            $product = Product::find($id);
        }
        else {
            $product = Product::findByReference($id);
        }

        if($product) {

            if(!$product->is_visible && !$product->can_preview) {
                abort(403);
            }

            if($image = $product->previewImage()) {
                return $image;
            }
        }

        abort(404);
    }

    /**
     * Large
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function large(Request $request, $id)
    {
        if(is_numeric($id)) {
            $product = Product::find($id);
        }
        else {
            $product = Product::findByReference($id);
        }

        if($product) {

            if(!$product->is_visible && !$product->can_preview) {
                abort(403);
            }

            if($image = $product->largeImage()) {
                return $image;
            }
        }

        abort(404);
    }

    /**
     * Full
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function full(Request $request, $id)
    {
        if(is_numeric($id)) {
            $product = Product::find($id);
        }
        else {
            $product = Product::findByReference($id);
        }

        if($product) {

            if(!$product->is_visible && !$product->can_preview) {
                abort(403);
            }

            if($image = $product->largeImage()) {
                return $image;
            }
        }

        abort(404);
    }

    /**
     * Thumbnail
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function thumbnail(Request $request, $id)
    {
        if(is_numeric($id)) {
            $product = Product::find($id);
        }
        else {
            $product = Product::findByReference($id);
        }

        if($product) {

            if(!$product->is_visible && !$product->can_preview) {
                abort(403);
            }

            if($image = $product->thumbnailImage()) {
                return $image;
            }

            return $this->defaultThumbnail();
        }

        abort(404);
    }
}
