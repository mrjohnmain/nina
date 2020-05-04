<?php

namespace MrJohnMain\Nina\Http\Controllers\Category;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ArticleController extends \MrJohnMain\Nina\Http\Controllers\Controller
{
    /**
     * Show the article category page.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        return view('nina::category.article')
                    ->with('title', 'Artice Categories')
                    ->with('categories', \MrJohnMain\Nina\Category::article()->simplePaginate(15));
    }
}
