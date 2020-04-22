<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

use MrJohnMain\Nina\Models\Page;
use MrJohnMain\Nina\Http\Requests\Page as PageRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PageController extends \MrJohnMain\Nina\Http\Controllers\Controller
{
    /**
     * Show the page dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        return view('nina::admin.page.index')
                    ->with('title', 'Pages')
                    ->with('pages', Page::active()->orderBy('name', 'asc')->get());
    }

    /**
     * Show the page list.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function list()
    {
        return view('nina::admin.page.list')
                    ->with('pages', Page::active()->orderBy('name', 'asc')->get());
    }

    /**
     * Create a record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function create(Request $request)
    {
        return view('nina::admin.page.create')
                    ->with('title', 'Create New Page')
                    ->with('page', new \MrJohnMain\Nina\Models\Page);
    }

    /**
     * Store a record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function store(PageRequest $request)
    {
        if($page = Page::create($request->all())) {
            $page->categories()->sync($request->category_id ?: []);
            $page->saveImages($request);

            return $this->sendSuccess('The Page has been created');
        }

        abort(404);
    }

    /**
     * Show the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function show(Request $request, $page_id)
    {
        if($page = Page::find($page_id)) {
            return view('nina::admin.page.show')
                        ->with('title', 'Editing ' . $page->name)
                        ->with('page', $page);
        }

        abort(404);
    }

    /**
     * Edit the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function edit(Request $request, $page_id)
    {
        if($page = Page::find($page_id)) {
            return view('nina::admin.page.edit')
                        ->with('title', 'Editing ' . $page->name)
                        ->with('page', $page);
        }

        abort(404);
    }

    /**
     * Update the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function update(PageRequest $request, $page_id)
    {
        if($page = Page::find($page_id)) {

            if($page->update($request->all())) {
                $page->categories()->sync($request->category_id ?: []);
                $page->saveImages($request);

                return $this->sendSuccess('The Page has been updated');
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
    public function destroy(Request $request, $page_id)
    {
        if($page = Page::find($page_id)) {
            $page->delete();

            return $this->sendSuccess('The Page has been deleted');
        }

        abort(404);
    }
}
