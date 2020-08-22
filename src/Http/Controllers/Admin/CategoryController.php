<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

use MrJohnMain\Nina\Models\Category;
use MrJohnMain\Nina\Http\Requests\Category as CategoryRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CategoryController extends \MrJohnMain\Nina\Http\Controllers\Controller
{
    /**
     * Show the FAQ dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request)
    {
        return view('nina::admin.category.index')
                    ->with('title', 'Categories')
                    ->with('categories', Category::get());
    }

    /**
     * Show the FAQ list.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function list(Request $request)
    {
        return view('nina::admin.category.list')
                    ->with('categories', Category::get());
    }

    /**
     * Display selector
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function select(Request $request, $type)
    {
        return view('nina::admin.category.select')
                    ->with('category', null)
                    ->with('type', $type);
    }

    /**
     * Create a record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function create(Request $request)
    {
        return view('nina::admin.category.create')
                    ->with('title', 'Create New Category');
    }

    /**
     * Store a record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function store(CategoryRequest $request)
    {
        if($category = Category::create($request->all()))
            return $this->sendSuccess('The Category has been created');

        abort(404);
    }

    /**
     * Show the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function show(Request $request, $category_id)
    {
        if($category = Category::find($category_id)) {
            return view('nina::admin.category.show')
                        ->with('title', 'Editing ' . $category->name)
                        ->with('category', $category);
        }

        abort(404);
    }

    /**
     * Edit the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function edit(Request $request, $category_id)
    {
        if($category = Category::find($category_id)) {
            return view('nina::admin.category.edit')
                        ->with('title', 'Editing ' . $category->name)
                        ->with('category', $category);
        }

        abort(404);
    }

    /**
     * Update the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function update(CategoryRequest $request, $category_id)
    {
        if($category = Category::find($category_id)) {

            if($category->update($request->all()))
                return $this->sendSuccess('The Category has been updated');

            return $this->sendFailure();
        }

        abort(404);
    }

    /**
     * Delete the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function destroy(Request $request, $category_id)
    {
        if($category = Category::find($category_id)) {
            $category->delete();

            return $this->sendSuccess('The Category has been deleted');
        }

        abort(404);
    }

    /**
     * Resync
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function resync(Request $request)
    {
        Category::get()->each(function($category) {
            \MrJohnMain\Nina\Helpers\Cache::category($category);
        });

        return $this->sendSuccess('The Categories have been resynced');
    }
}
