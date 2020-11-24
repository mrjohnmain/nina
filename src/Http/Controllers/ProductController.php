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
        if(is_numeric($id))
            $product = Product::find($id);
        else
            $product = Product::findByReference($id);

        if($product) {
            if(!$product->is_visible)
                abort(403);

            $product->flagViewed();

            $view = view()->exists('product.show') ? view('product.show') : view('nina::product.show');

            return $view->with('title', $product->name)
                        ->with('product', $product)
                        ->with('categories', $product->category_hierarchy);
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
        if(is_numeric($id))
            $product = Product::find($id);
        else
            $product = Product::findByReference($id);

        if($product) {
            if(!$product->is_visible && !$this->active_user->isAdmin())
                abort(403);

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
        if(is_numeric($id))
            $product = Product::find($id);
        else
            $product = Product::findByReference($id);

        if($product) {
            if(!$product->is_visible && !$this->active_user->isAdmin())
                abort(403);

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
        if(is_numeric($id))
            $product = Product::find($id);
        else
            $product = Product::findByReference($id);

        if($product) {
            if(!$product->is_visible && !$this->active_user->isAdmin())
                abort(403);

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
        if(is_numeric($id))
            $product = Product::find($id);
        else
            $product = Product::findByReference($id);

        if($product) {
            if(!$product->is_visible && !$this->active_user->isAdmin())
                abort(403);

            if($image = $product->thumbnailImage()) {
                return $image;
            }

            $text = 'No Thumbnail';

            $font  = 3;
            $width = imagefontwidth($font) * strlen($text);
            $height = imagefontheight($font);
            $x = (config('nina.image.dimensions.thumbnail.x') / 2) - ($width / 2);
            $y = (config('nina.image.dimensions.thumbnail.y') / 2) - ($height / 2);

            $image = imagecreatetruecolor(config('nina.image.dimensions.thumbnail.x'), config('nina.image.dimensions.thumbnail.y'));

            imagefill($image, 0, 0, imagecolorallocate($image, 240, 240, 240));

            $color = imagecolorallocate($image, 64, 64, 64);
            imagerectangle($image, 1, 1, config('nina.image.dimensions.thumbnail.x') - 2, config('nina.image.dimensions.thumbnail.y') - 2, $color);

            imagestring($image, $font, $x , $y, $text, $color);

            header('Content-type: image/png');
            imagepng($image);
            exit();

        }

        abort(404);
    }
}
