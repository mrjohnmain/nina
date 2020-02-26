<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $featured_designs = \App\Design::where('featured', true)
                                            ->where('share', true)
                                            ->where('active', true)
                                            ->inRandomOrder()
                                            ->limit(12)
                                            ->get();

        $viewed_designs = \App\Design::where('featured', true)
                                            ->where('share', true)
                                            ->where('active', true)
                                            ->orderBy('views', 'desc')
                                            ->limit(12)
                                            ->get();

        return view('index')
                        ->with('featured_designs', $featured_designs)
                        ->with('viewed_designs', $viewed_designs);
    }
}
