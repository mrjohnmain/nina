<?php

namespace App\Http\Controllers\Product;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ImageController extends \App\Http\Controllers\Controller
{
    /**
     * Preview
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function preview(Request $request, $id)
    {
        if($product = \App\Product::find($id)) {
            if($image = $product->previewImage()) {
                return $image->response('jpg', 70);
            }
        }

        abort(404);
    }

    /**
     * Full
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function large(Request $request, $id)
    {
        if($product = \App\Product::find($id)) {

            if($image = $product->largeImage()) {
                return $image->response('jpg', 70);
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
        if($product = \App\Product::find($id)) {
            if(!$product->isAuthorised())
                abort(403);

            if($image = $product->thumbnailImage()) {
                return $image->response('jpg', 70);
            }

            $text = 'No Thumbnail';

            $font  = 3;
            $width = imagefontwidth($font) * strlen($text);
            $height = imagefontheight($font);
            $x = (config('app.dimensions.thumbnail.x') / 2) - ($width / 2);
            $y = (config('app.dimensions.thumbnail.y') / 2) - ($height / 2);

            $image = imagecreatetruecolor(config('app.dimensions.thumbnail.x'), config('app.dimensions.thumbnail.y'));

            imagefill($image, 0, 0, imagecolorallocate($image, 240, 240, 240));

            $color = imagecolorallocate($image, 64, 64, 64);
            imagerectangle($image, 1, 1, config('app.dimensions.thumbnail.x') - 2, config('app.dimensions.thumbnail.y') - 2, $color);

            imagestring($image, $font, $x , $y, $text, $color);

            header('Content-type: image/png');
            imagepng($image);
            exit();

        }

        abort(404);
    }
}
