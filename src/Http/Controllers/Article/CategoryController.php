<?php

namespace MrJohnMain\Nina\Http\Controllers\Article;

use Illuminate\Http\Request;
use MrJohnMain\Nina\Models\Article;
use MrJohnMain\Nina\Models\Category;
use Illuminate\Support\Facades\Validator;

class CategoryController extends \MrJohnMain\Nina\Http\Controllers\Controller
{
    protected $type = 'article';

    use \MrJohnMain\Nina\Traits\Controller\Category;
}
