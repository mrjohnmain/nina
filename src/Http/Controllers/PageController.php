<?php

namespace MrJohnMain\Nina\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use MrJohnMain\Nina\Models\Page;

class PageController extends Controller
{
    /**
     * Show page
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function show(Request $request, $id)
    {
        if(is_numeric($id)) {
            $page = Page::find($id);
        }
        else {
            $page = Page::findByReference($id);
        }

        if($page) {

            if($page->is_visible || ($request->preview && $page->can_preview)) {

                $page->flagViewed();

                $view = view()->exists('page.show') ? view('page.show') : view('nina::page.show');

                return $view->with('title', $page->name)
                            ->with('page', $page);
            }

            abort(403);
        }

        abort(404);
    }
}
