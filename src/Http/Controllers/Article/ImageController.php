<?php

namespace MrJohnMain\Nina\Http\Controllers\Article;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ImageController extends \MrJohnMain\Nina\Http\Controllers\Controller
{
    /**
     * Full
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function full(Request $request, $article_id, $image_id)
    {
        if($article = \MrJohnMain\Nina\Models\Article::find($article_id)) {
            if($image = $article->images()->where('images.id', $image_id)->first()) {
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
    public function large(Request $request, $article_id, $image_id)
    {
        if($article = \MrJohnMain\Nina\Models\Article::find($article_id)) {
            if($image = $article->images()->where('images.id', $image_id)->first()) {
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
    public function preview(Request $request, $article_id, $image_id)
    {
        if($article = \MrJohnMain\Nina\Models\Article::find($article_id)) {
            if($image = $article->images()->where('images.id', $image_id)->first()) {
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
    public function thumbnail(Request $request, $article_id, $image_id)
    {
        if($article = \MrJohnMain\Nina\Models\Article::find($article_id)) {
            if($image = $article->images()->where('images.id', $image_id)->first()) {
                return $image->thumbnail();
            }
        }

        abort(404);
    }
}
