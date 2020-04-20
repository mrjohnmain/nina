<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request)
    {
        return view('admin.index')
                    ->with('title', 'Administration')
                    ->with('access_logs', \App\Helper\Log::accessByUser())
                    ->with('colors', ['red', 'orange', 'yellow', 'green', 'teal', 'blue', 'lilac', 'indigo', 'purple', 'pink', 'brown', 'black'])
                    ->with('index', 0);
    }
    /**
     * Search
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function search(Request $request)
    {
        return view('admin.search')
                    ->with('title', 'Search')
                    ->with('search_term', $request->search_term);
    }
}
