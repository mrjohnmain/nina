<?php

namespace MrJohnMain\Nina\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use MrJohnMain\Nina\Models\Category;

class CategoryController extends Controller
{
    /**
     * Show the Category page.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request)
    {
        $view = view()->exists('category.index') ? view('category.index') : view('nina::category.index');

        return $view->with('title', 'Categories')
                    ->with('categories', Category::active()->get());
    }

    /**
     * Show the Category page.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function show(Request $request, $id)
    {
        if($category = \Category::find($id)) {
            if(!$category->active) {
                abort(403);
            }

            $view = view()->exists('category.show') ? view('category.show') : view('nina::category.show');

            return $view->with('title', $category->name)
                        ->with('category', $category);
        }

        abort(404);
    }
}
