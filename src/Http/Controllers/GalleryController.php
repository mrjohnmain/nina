<?php

namespace MrJohnMain\Nina\Http\Controllers;

use Illuminate\Http\Request;
use MrJohnMain\Nina\Models\Gallery;
use Illuminate\Support\Facades\Validator;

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
                    ->with('galleries', Gallery::active()->get());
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
        if(is_numeric($id)) {
            $gallery = Gallery::find($id);
        }
        else {
            $gallery = Gallery::findByReference($id);
        }

        if($gallery) {

            if(!$gallery->active && !$this->active_user->isAdmin())
                abort(403);

            if($image = $gallery->thumbnailImage()) {
                return $image;
            }

            return $this->defaultThumbnail();
        }

        abort(404);
    }
}
