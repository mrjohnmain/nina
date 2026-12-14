<?php

namespace MrJohnMain\Nina\Http\Controllers;

use Illuminate\Http\Request;
use \MrJohnMain\Nina\Models\Article;
use Illuminate\Support\Facades\Validator;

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
        if(is_numeric($id)) {
            $article = Article::find($id);
        }
        else {
            $article = Article::findByReference($id);
        }

        if($article) {

            if($article->is_visible || ($request->preview && $article->can_preview)) {

                $article->flagViewed();

                $view = view()->exists('article.show') ? view('article.show') : view('nina::article.show');
                
                return $view->with('title', $article->name)
                            ->with('article', $article);
            }

            abort(403);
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
            $article = Article::find($id);
        }
        else {
            $article = Article::findByReference($id);
        }

        if($article) {

            if(!$article->is_visible && !$article->can_preview) {
                abort(403);
            }

            if($image = $article->thumbnailImage()) {
                return $image;
            }

            return $this->defaultThumbnail();
        }

        abort(404);
    }
}
