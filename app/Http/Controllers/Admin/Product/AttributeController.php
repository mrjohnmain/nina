<?php

namespace App\Http\Controllers\Admin\Product;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AttributeController extends \App\Http\Controllers\Controller
{
    /**
     * Show the FAW page.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        return view('gallery.index')
                    ->with('title', 'Gallery')
                    ->with('designs', \App\Design::shared()->simplePaginate(15));
    }
}
