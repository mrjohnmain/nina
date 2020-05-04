<?php

namespace MrJohnMain\Nina\Http\Controllers\Category;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PostController extends \MrJohnMain\Nina\Http\Controllers\Controller
{
    /**
     * Show the product category page.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        return view('nina::category.post')
                    ->with('title', 'Post Categories')
                    ->with('categories', \MrJohnMain\Nina\Category::post()->simplePaginate(15));
    }
}
