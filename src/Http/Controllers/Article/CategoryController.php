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
        $references = collect(explode('/', $category_references));

        if($references->isNotEmpty()) {
            $last_reference = $references->last();

            if(is_numeric($article_reference))
                $article = Article::find($last_reference);
            else
                $article = Article::findByReference($last_reference);

            if($article && $article->can_view) {
                return redirect()->route('article.category.show', $category_references);
            }
        }

        $categories = collect([]);

        foreach($references as $category_reference) {
            if($category = Category::where('reference', $category_reference)->first()) {
                if(!$category->can_view || !$category->isArticle()) {
                    return redirect()->route('home');
                }

                if($categories->isEmpty() || $categories->last()->children()->pluck('categories.id')->contains($category->id)) {
                    $categories->push($category);
                }
                else {
                    return redirect()->route('home');
                }
            }
        }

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
    public function show(Request $request, $category_references)
    {
        $references = collect(explode('/', $category_references));

        $article_reference = $references->pop();

        if(is_numeric($article_reference))
            $article = Article::find($article_reference);
        else
            $article = Article::findByReference($article_reference);

        if(!$article)
            return redirect()->route('home');

        $categories = collect([]);

        foreach(explode('/', $category_references) as $category_reference) {
            if($category = Category::where('reference', $category_reference)->first()) {
                if(!$category->can_view || !$category->isArticle()) {
                    return redirect()->route('home');
                }

                if($categories->isEmpty() || $categories->last()->children()->pluck('categories.id')->contains($category->id)) {
                    $categories->push($category);
                }
                else {
                    return redirect()->route('home');
                }
            }
        }

        $base_category = $categories->last();

        if(!$base_category->displayArticles()->pluck('articles.id')->contains($article->id))
            return redirect()->route('home');

        $view = view()->exists('article.category.show') ? view('article.category.show') : view('nina::article.category.show');

        return $view->with('title', $article->name)
                    ->with('categories', $categories)
                    ->with('base_category', $base_category)
                    ->with('article', $article);

        abort(404);
    }
}
