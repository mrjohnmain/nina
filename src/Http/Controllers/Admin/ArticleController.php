<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

use MrJohnMain\Nina\Models\Article;
use MrJohnMain\Nina\Http\Requests\Article as ArticleRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ArticleController extends \MrJohnMain\Nina\Http\Controllers\Controller
{
    /**
     * Show the article dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        return view('nina::admin.article.index')
                    ->with('title', 'Articles')
                    ->with('articles', Article::orderBy('name', 'asc')->get());
    }

    /**
     * Show the article list.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function list()
    {
        return view('nina::admin.article.list')
                    ->with('articles', Article::orderBy('name', 'asc')->get());
    }

    /**
     * Create a record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function create(Request $request)
    {
        return view('nina::admin.article.create')
                    ->with('title', 'Create New Article')
                    ->with('article', new \MrJohnMain\Nina\Models\Article);
    }

    /**
     * Store a record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function store(ArticleRequest $request)
    {
        if($article = Article::create($request->all())) {
            $article->categories()->sync(array_filter($request->category_id) ?: []);
            $article->saveImages($request);
            $article->saveFiles($request);

            return $this->sendSuccess('The Article has been created');
        }

        abort(404);
    }

    /**
     * Show the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function show(Request $request, $article_id)
    {
        if($article = Article::find($article_id)) {
            return view('nina::admin.article.show')
                        ->with('title', 'Editing ' . $article->name)
                        ->with('article', $article);
        }

        abort(404);
    }

    /**
     * Edit the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function edit(Request $request, $article_id)
    {
        if($article = Article::find($article_id)) {
            return view('nina::admin.article.edit')
                        ->with('title', 'Editing ' . $article->name)
                        ->with('article', $article);
        }

        abort(404);
    }

    /**
     * Update the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function update(ArticleRequest $request, $article_id)
    {
        if($article = Article::find($article_id)) {

            if($article->update($request->all())) {
                $article->categories()->sync(array_filter($request->category_id) ?: []);
                $article->saveImages($request);
                $article->saveFiles($request);

                return $this->sendSuccess('The Article has been updated');
            }

            return $this->sendFailure();
        }

        abort(404);
    }

    /**
     * Delete the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function destroy(Request $request, $article_id)
    {
        if($article = Article::find($article_id)) {
            $article->delete();

            return $this->sendSuccess('The Article has been deleted');
        }

        abort(404);
    }
}
