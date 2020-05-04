<?php

namespace MrJohnMain\Nina\Http\Controllers\Category;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProductController extends \MrJohnMain\Nina\Http\Controllers\Controller
{
    /**
     * Show the product category page.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        return view('nina::category.product')
                    ->with('title', 'Product Categories')
                    ->with('categories', \MrJohnMain\Nina\Category::product()->simplePaginate(15));
    }
}
