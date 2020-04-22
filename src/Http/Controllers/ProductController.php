<?php

namespace MrJohnMain\Nina\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{
    /**
     * Show the FAW page.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        return view('nina::product.index')
                    ->with('title', 'Products')
                    ->with('products', \MrJohnMain\Nina\Models\Product::active()->simplePaginate(15));
    }

    /**
     * Thumbnail
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function thumbnail(Request $request, $id)
    {
        if($product = \MrJohnMain\Nina\Models\Product::find($id)) {
            if(!$product->isAuthorised())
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
