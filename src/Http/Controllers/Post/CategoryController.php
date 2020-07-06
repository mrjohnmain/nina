<?php

namespace MrJohnMain\Nina\Http\Controllers\Post;

use Illuminate\Http\Request;
use MrJohnMain\Nina\Models\Post;
use MrJohnMain\Nina\Models\Category;
use Illuminate\Support\Facades\Validator;

class CategoryController extends \MrJohnMain\Nina\Http\Controllers\Controller
{
    protected $type = 'post';

    use \MrJohnMain\Nina\Traits\Controller\Category;
}
