<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

use Illuminate\Http\Request;

class SearchController extends \MrJohnMain\Nina\Http\Controllers\AdminController
{
    /**
     * Search
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request)
    {
        if($request->search_term) {

            session()->put('search_term', $request->search_term);

            if(!$request->ajax())
                return redirect()->route('admin.index');

            $search_data = $this->searchData();

            $has_search_data = $search_data->filter(function($element) {
                return $element->isNotEmpty(); 
            })->isNotEmpty();

            return view('nina::admin.search')
                            ->with('search_term', session('search_term'))
                            ->with('search_data', $search_data)
                            ->with('has_search_data', $has_search_data);
        }

        if(!$request->ajax())
            return redirect()->route('admin.index');

        return $this->sendFailure('No Search Terms Given');
    }

    public function clear(Request $request) {
        session()->forget('search_term');

        return $this->sendSuccess();
    }
}
