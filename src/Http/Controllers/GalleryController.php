<?php

namespace MrJohnMain\Nina\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use MrJohnMain\Nina\Models\Gallery;

class GalleryController extends Controller
{
    /**
     * Gallery index page
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $view = view()->exists('gallery.index') ? view('gallery.index') : view('nina::gallery.index');

        return $view->with('title', config('nina.sections.gallery', 'Galleries'))
                    ->with('galleries', Gallery::active());
    }

    /**
     * Show gallery
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function show(Request $request, $id)
    {
        if(is_numeric($id))
            $gallery = Gallery::find($id);
        else
            $gallery = Gallery::findByReference($id);

        if($gallery) {
            if(!$gallery->active)
                abort(403);

            $view = view()->exists('gallery.show') ? view('gallery.show') : view('nina::gallery.show');

            return $view->with('title', $gallery->name)
                        ->with('gallery', $gallery);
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
            $gallery = Gallery::find($id);
        else
            $gallery = Gallery::findByReference($id);

        if($gallery) {
            if(!$gallery->active && !$this->active_user->isAdmin())
                abort(403);

            if($image = $gallery->thumbnailImage()) {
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
