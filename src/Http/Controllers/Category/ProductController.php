<?php

namespace MrJohnMain\Nina\Http\Controllers\Category;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProductController extends \MrJohnMain\Nina\Http\Controllers\Controller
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
