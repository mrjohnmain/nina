<?php

namespace MrJohnMain\Nina\Traits\Controller;

use Illuminate\Http\Request;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
trait Image {

    public function full(Request $request, $parent_id, $image_id) {
        if(!$this->checkParent($parent_id))
            abort(403);

        if($image = $this->getImage($image_id))
            \MrJohnMain\Nina\Library\Image::full($image);

        abort(404);
    }

    public function thumbnail(Request $request, $parent_id, $image_id) {
        if(!$this->checkParent($parent_id))
            abort(403);

        if($image = $this->getImage($image_id))
            \MrJohnMain\Nina\Library\Image::thumbnail($image);

        abort(404);
    }

    public function preview(Request $request, $parent_id, $image_id) {
        if(!$this->checkParent($parent_id))
            abort(403);

        if($image = $this->getImage($image_id))
            \MrJohnMain\Nina\Library\Image::preview($image);

        abort(404);
    }

    public function large(Request $request, $parent_id, $image_id) {
        if(!$this->checkParent($parent_id))
            abort(403);

        if($image = $this->getImage($image_id))
            \MrJohnMain\Nina\Library\Image::large($image);

        abort(404);
    }

    public function width(Request $request, $parent_id, $image_id, $width) {
        if(!$this->checkParent($parent_id))
            abort(403);

        if($image = $this->getImage($image_id))
            \MrJohnMain\Nina\Library\Image::render($image, 'width', ['width' => $width]);

        abort(404);
    }

    public function height(Request $request, $parent_id, $image_id, $height) {
        if(!$this->checkParent($parent_id))
            abort(403);

        if($image = $this->getImage($image_id))
            \MrJohnMain\Nina\Library\Image::render($image, 'height', ['height' => $height]);

        abort(404);
    }

    public function scale(Request $request, $parent_id, $image_id, $width, $height) {
        if(!$this->checkParent($parent_id))
            abort(403);

        if($image = $this->getImage($image_id))
            \MrJohnMain\Nina\Library\Image::render($image, 'scale', ['width' => $width, 'height' => $height]);

        abort(404);
    }

    public function pad(Request $request, $parent_id, $image_id, $width, $height) {
        if(!$this->checkParent($parent_id))
            abort(403);

        if($image = $this->getImage($image_id))
            \MrJohnMain\Nina\Library\Image::render($image, 'pad', ['width' => $width, 'height' => $height]);

        abort(404);
    }

    public function crop(Request $request, $parent_id, $image_id, $width, $height) {
        if(!$this->checkParent($parent_id))
            abort(403);

        if($image = $this->getImage($image_id))
            \MrJohnMain\Nina\Library\Image::render($image, 'crop', ['width' => $width, 'height' => $height]);

        abort(404);
    }

    /**
     * Chek parent
     * @param integer $id Parent ID
     * @return boolean
     */
    protected function checkParent($id) {

        switch($this->type) {
            case 'article':
                $parent = \MrJohnMain\Nina\Models\Article::find($id);
            case 'post':
                $parent = \MrJohnMain\Nina\Models\Post::find($id);
            case 'product':
                $parent = \MrJohnMain\Nina\Models\Product::find($id);
            case 'page':
                $parent = \MrJohnMain\Nina\Models\Page::find($id);
        }

        return ($parent && $parent->isAuthorised())
    }

    /**
     * Get image
     * @param integer $id File ID
     * @return boolean
     */
    protected function getImage($id) {

        if($image = \MrJohnMain\Nina\Models\Image::find($id)) {
            if(!$image->can_view)
                abort(403);

            if(!$image->hasFile())
                abort(404);

            return $image;
        }

        return false;
    }

    /**
     * Get type
     * @return string
     */
    protected function getTypeAttribute() {
        return kebab_case(class_basename(get_called_class()));
    }
}