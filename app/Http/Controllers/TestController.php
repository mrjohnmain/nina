<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TestController extends Controller
{
    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        return view('test.index')
                    ->with('design', \App\Helper\Test::design())
                    ->with('title', 'Render Test');
    }

    /**
     * Preview
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function preview(Request $request, $design_id)
    {
        return view('test.preview')
                    ->with('title', 'Render Test Preview');
    }

    public function imageRender() {
        header('Content-type: image/png');
        imagepng(\App\Helper\Test::imageRendered());
        exit();
    }

    public function imageClean() {
        header('Content-type: image/png');
        imagepng(\App\Helper\Test::imageClean());
        exit();
    }
}
