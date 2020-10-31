<?php

namespace MrJohnMain\Nina\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use \MrJohnMain\Nina\Models\Article;

class ArticleController extends Controller
{
    /**
     * Article index page
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $view = view()->exists('article.index') ? view('article.index') : view('nina::article.index');

        return $view->with('title', 'Articles')
                    ->with('articles', Article::visible()->orderBy('published_at', 'desc')->simplePaginate(15));
    }

    /**
     * Show article
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function show(Request $request, $id)
    {
        if(is_numeric($id))
            $article = Article::find($id);
        else
            $article = Article::findByReference($id);

        if($article && $article->is_visible) {
            $article->flagViewed();

            $view = view()->exists('article.show') ? view('article.show') : view('nina::article.show');

            if(!$article->is_visible)
                abort(403);
            
            return $view->with('title', $article->name)
                        ->with('article', $article);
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
            $article = Article::find($id);
        else
            $article = Article::findByReference($id);

        if($article) {
            if(!$article->is_visible && !$this->active_user->isAdmin())
                abort(403);

            if($image = $article->thumbnailImage()) {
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
