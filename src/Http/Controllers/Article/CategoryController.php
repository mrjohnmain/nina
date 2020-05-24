<?php

namespace MrJohnMain\Nina\Http\Controllers\Article;

use Illuminate\Http\Request;
use MrJohnMain\Nina\Models\Article;
use MrJohnMain\Nina\Models\Category;
use Illuminate\Support\Facades\Validator;

class CategoryController extends \MrJohnMain\Nina\Http\Controllers\Controller
{
    /**
     * Show category
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request, $category_references)
    {
        $categories = collect([]);

        collect(explode('/', $category_references))->each(function($category_reference) use ($categories) {
            if($category = Category::where('reference', $category_reference)->first()) {
                if(!$category->isArticle()) {
                    return redirect()->route('home');
                }

                if($categories->isEmpty() || $categories->last()->children()->pluck('categories.id')->contains($category->id)) {
                    $categories->push($category);
                }
                else {
                    return redirect()->route('home');
                }
            }
        });

        $base_category = $categories->last();

        $view = view()->exists('article.category.index') ? view('article.category.index') : view('nina::article.category.index');

        return $view->with('title', $base_category->name)
                    ->with('categories', $categories)
                    ->with('base_category', $base_category)
                    ->with('articles', $base_category->displayArticlesHierarchy()->simplePaginate(15));

        abort(404);
    }

    /**
     * Show article
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function show(Request $request, $category_references, $id)
    {
        if(is_numeric($id))
            $article = Article::find($id);
        else
            $article = Article::findByReference($id);

        if(!$article)
            return redirect()->route('home');

        $categories = collect([]);

        collect(explode('/', $category_references))->each(function($category_reference) use ($categories) {
            if($category = Category::where('reference', $category_reference)->first()) {
                if(!$category->isArticle()) {
                    return redirect()->route('home');
                }

                if($categories->isEmpty() || $categories->last()->children()->pluck('categories.id')->contains($category->id)) {
                    $categories->push($category);
                }
                else {
                    return redirect()->route('home');
                }
            }
        });

        $base_category = $categories->last();

        if(!$base_category->activeArticles()->pluck('articles.id')->contains($article->id))
            return redirect()->route('home');

        $view = view()->exists('article.category.show') ? view('article.category.show') : view('nina::article.category.show');

        return $view->with('title', $article->name)
                    ->with('categories', $categories)
                    ->with('base_category', $base_category)
                    ->with('article', $article);

        abort(404);
    }
}
