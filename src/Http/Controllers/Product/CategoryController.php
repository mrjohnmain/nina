<?php

namespace MrJohnMain\Nina\Http\Controllers\Product;

use Illuminate\Http\Request;
use MrJohnMain\Nina\Models\Product;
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
                if(!$category->isProduct()) {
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

        $view = view()->exists('product.category.index') ? view('product.category.index') : view('nina::product.category.index');

        return $view->with('title', $base_category->name)
                    ->with('categories', $categories)
                    ->with('base_category', $base_category)
                    ->with('products', $base_category->displayProducts()->simplePaginate(15));

        abort(404);
    }

    /**
     * Show product
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function show(Request $request, $category_references, $id)
    {
        if(is_numeric($id))
            $product = Product::find($id);
        else
            $product = Product::findByReference($id);

        if(!$product)
            return redirect()->route('home');

        $categories = collect([]);

        collect(explode('/', $category_references))->each(function($category_reference) use ($categories) {
            if($category = Category::where('reference', $category_reference)->first()) {
                if(!$category->isProduct()) {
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

        if(!$base_category->activeProducts()->pluck('products.id')->contains($product->id))
            return redirect()->route('home');

        $view = view()->exists('product.category.show') ? view('product.category.show') : view('nina::product.category.show');

        return $view->with('title', $product->name)
                    ->with('categories', $categories)
                    ->with('base_category', $base_category)
                    ->with('product', $product);

        abort(404);
    }

    /**
     * Level one category
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function levelOne(Request $request, $level_one_id)
    {
        if(is_numeric($level_one_id))
            $level_one_category = Category::find($level_one_id);
        else
            $level_one_category = Category::findByReference($level_one_id);

        if($level_one_category) {

            $view = view()->exists('product.category.index') ? view('product.category.index') : view('nina::product.category.index');

            return $view->with('title', $level_one_category->name)
                        ->with('category', $level_one_category)
                        ->with('products', $level_one_category->displayProducts()->simplePaginate(15));
        }

        abort(404);
    }

    /**
     * Level two category
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function levelTwo(Request $request, $level_one_id, $level_two_id)
    {
        if(is_numeric($level_one_id))
            $level_one_category = Category::find($level_one_id);
        else
            $level_one_category = Category::findByReference($level_one_id);

        if($level_one_category) {

            if(is_numeric($level_two_id))
                $level_two_category = Category::find($level_two_id);
            else
                $level_two_category = Category::findByReference($level_two_id);

            if($level_two_category) {

                $view = view()->exists('product.category.level-two') ? view('product.category.level-two') : view('nina::product.category.level-two');

                return $view->with('title', $level_one_category->name . ' | ' . $level_two_category->name)
                            ->with('level_one_category', $level_one_category)
                            ->with('level_two_category', $level_two_category)
                            ->with('category', $level_two_category)
                            ->with('products', $level_two_category->displayProducts()->simplePaginate(15));
            }
        }

        abort(404);
    }

    /**
     * Level three category
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function levelThree(Request $request, $level_one_id, $level_two_id, $level_three_id)
    {
        if(is_numeric($level_one_id))
            $level_one_category = Category::find($level_one_id);
        else
            $level_one_category = Category::findByReference($level_one_id);

        if($level_one_category) {

            if(is_numeric($level_two_id))
                $level_two_category = Category::find($level_two_id);
            else
                $level_two_category = Category::findByReference($level_two_id);

            if($level_two_category) {

                if(is_numeric($level_three_id))
                    $level_three_category = Category::find($level_three_id);
                else
                    $level_three_category = Category::findByReference($level_three_id);

                if($level_three_category) {

                    $view = view()->exists('product.category.level-three') ? view('product.category.level-three') : view('nina::product.category.level-three');

                    return $view->with('title', $level_one_category->name . ' | ' . $level_two_category->name . ' | ' . $level_three_category->name)
                                ->with('level_one_category', $level_one_category)
                                ->with('level_two_category', $level_two_category)
                                ->with('level_three_category', $level_three_category)
                                ->with('category', $level_three_category)
                                ->with('products', $level_three_category->displayProducts()->simplePaginate(15));
                }
            }
        }

        abort(404);
    }
}
