<?php

namespace MrJohnMain\Nina\Http\Controllers\Post;

use Illuminate\Http\Request;
use MrJohnMain\Nina\Models\Post;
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
                if(!$category->isPost()) {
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

        $view = view()->exists('post.category.index') ? view('post.category.index') : view('nina::post.category.index');

        return $view->with('title', $base_category->name)
                    ->with('categories', $categories)
                    ->with('base_category', $base_category)
                    ->with('posts', $base_category->displayPostsHierarchy()->simplePaginate(15));

        abort(404);
    }

    /**
     * Show post
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function show(Request $request, $category_references, $id)
    {
        if(is_numeric($id))
            $post = Post::find($id);
        else
            $post = Post::findByReference($id);

        if(!$post)
            return redirect()->route('home');

        $categories = collect([]);

        collect(explode('/', $category_references))->each(function($category_reference) use ($categories) {
            if($category = Category::where('reference', $category_reference)->first()) {
                if(!$category->isPost()) {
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

        if(!$base_category->activePosts()->pluck('posts.id')->contains($post->id))
            return redirect()->route('home');

        $view = view()->exists('post.category.show') ? view('post.category.show') : view('nina::post.category.show');

        return $view->with('title', $post->name)
                    ->with('categories', $categories)
                    ->with('base_category', $base_category)
                    ->with('post', $post);

        abort(404);
    }
}
