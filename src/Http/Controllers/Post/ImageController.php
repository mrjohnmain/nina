<?php

namespace MrJohnMain\Nina\Http\Controllers\Post;

use Illuminate\Http\Request;
use MrJohnMain\Nina\Models\Post;
use Illuminate\Support\Facades\Validator;

class ImageController extends \MrJohnMain\Nina\Http\Controllers\Controller
{
    /**
     * Full
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function full(Request $request, $post_id, $image_id)
    {
        if($post = Post::find($post_id)) {
            if($image = $post->images()->where('images.id', $image_id)->first()) {
                return $image->full();
            }
        }

        abort(404);
    }

    /**
     * Large
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function large(Request $request, $post_id, $image_id)
    {
        if($post = Post::find($post_id)) {
            if($image = $post->images()->where('images.id', $image_id)->first()) {
                return $image->large();
            }
        }

        abort(404);
    }

    /**
     * Preview
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function preview(Request $request, $post_id, $image_id)
    {
        if($post = Post::find($post_id)) {
            if($image = $post->images()->where('images.id', $image_id)->first()) {
                return $image->preview();
            }
        }

        abort(404);
    }

    /**
     * Thumbnail
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function thumbnail(Request $request, $post_id, $image_id)
    {
        if($post = Post::find($post_id)) {
            if($image = $post->images()->where('images.id', $image_id)->first()) {
                return $image->thumbnail();
            }
        }

        abort(404);
    }
}
