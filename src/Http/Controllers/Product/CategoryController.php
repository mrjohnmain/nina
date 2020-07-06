<?php

namespace MrJohnMain\Nina\Http\Controllers\Product;

use Illuminate\Http\Request;
use MrJohnMain\Nina\Models\Product;
use MrJohnMain\Nina\Models\Category;
use Illuminate\Support\Facades\Validator;

class CategoryController extends \MrJohnMain\Nina\Http\Controllers\Controller
{
    protected $type = 'product';

    use \MrJohnMain\Nina\Traits\Controller\Category;
}
