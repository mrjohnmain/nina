<?php

namespace MrJohnMain\Nina\Http\Controllers;

use Illuminate\Http\Request;

class ImageController extends Controller
{

    public function full(Request $request, $parent_id, $image_id) {
        if($image = $this->getImage($image_id)) {
            if(!$this->checkParent($parent_id, $image))
                abort(403);

            return view('nina::image.show')
                            ->with('src', route($image->type . '.image.full', [$parent_id, $image->id]))
                            ->with('title', $image->name);
        }

        abort(404);
    }

    public function thumbnail(Request $request, $parent_id, $image_id) {

        if($image = $this->getImage($image_id)) {

            if(!$this->checkParent($parent_id, $image))
                abort(403);

            return view('nina::image.show')
                            ->with('src', route($image->type . '.image.thumbnail', [$parent_id, $image->id]))
                            ->with('title', $image->name);
        }

        abort(404);
    }

    public function preview(Request $request, $parent_id, $image_id) {
        if($image = $this->getImage($image_id)) {
            if(!$this->checkParent($parent_id, $image))
                abort(403);

            return view('nina::image.show')
                            ->with('src', route($image->type . '.image.preview', [$parent_id, $image->id]))
                            ->with('title', $image->name);
        }

        abort(404);
    }

    public function large(Request $request, $parent_id, $image_id) {
        if($image = $this->getImage($image_id)) {
            if(!$this->checkParent($parent_id, $image))
                abort(403);

            return view('nina::image.show')
                            ->with('src', route($image->type . '.image.large', [$parent_id, $image->id]))
                            ->with('title', $image->name);
        }

        abort(404);
    }

    public function width(Request $request, $parent_id, $image_id, $width) {
        if($image = $this->getImage($image_id)) {
            if(!$this->checkParent($parent_id, $image))
                abort(403);

            return view('nina::image.show')
                            ->with('src', route($image->type . '.image.width', [$parent_id, $image->id, $width]))
                            ->with('title', $image->name);
        }

        abort(404);
    }

    public function height(Request $request, $parent_id, $image_id, $height) {
        if($image = $this->getImage($image_id)) {
            if(!$this->checkParent($parent_id, $image))
                abort(403);

            return view('nina::image.show')
                            ->with('src', route($image->type . '.image.height', [$parent_id, $image->id, $height]))
                            ->with('title', $image->name);;
        }

        abort(404);
    }

    public function scale(Request $request, $parent_id, $image_id, $width, $height) {
        if($image = $this->getImage($image_id)) {
            if(!$this->checkParent($parent_id, $image))
                abort(403);

            return view('nina::image.show')
                            ->with('src', route($image->type . '.image.scale', [$parent_id, $image->id, $width, $height]))
                            ->with('title', $image->name);
        }

        abort(404);
    }

    public function pad(Request $request, $parent_id, $image_id, $width, $height) {
        if($image = $this->getImage($image_id)) {
            if(!$this->checkParent($parent_id, $image))
                abort(403);

            return view('nina::image.show')
                            ->with('src', route($image->type . '.image.pad', [$parent_id, $image->id, $width, $height]))
                            ->with('title', $image->name);
        }

        abort(404);
    }

    public function crop(Request $request, $parent_id, $image_id, $width, $height) {
        if($image = $this->getImage($image_id)) {
            if(!$this->checkParent($parent_id, $image))
                abort(403);

            return view('nina::image.show')
                            ->with('src', route($image->type . '.image.crop', [$parent_id, $image->id, $width, $height]))
                            ->with('title', $image->name);
        }

        abort(404);
    }

    /**
     * Chek parent
     * @param integer $id Parent ID
     * @return boolean
     */
    protected function checkParent($id, $image) {

        //This should only mean that the parent is new and not saved yet, so we have to say it's ok
        if(!$image->imageable || ($this->active_user && $this->active_user->isAdmin()))
            return true;

        $field = is_numeric($id) ? 'id' : 'identifier';

        if($image->imageable->$field != $id)
            return false;

        return $image->imageable->is_visible;
    }

    /**
     * Get image
     * @param integer $id File ID
     * @return boolean
     */
    protected function getImage($id) {

        if($image = \MrJohnMain\Nina\Models\Image::find($id)) {
            if(!$image->is_visible)
                abort(403);

            if(!$image->hasFile())
                abort(404);

            return $image;
        }

        return false;
    }
}