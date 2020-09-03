<?php

namespace MrJohnMain\Nina\Http\Controllers\Article;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TagController extends \MrJohnMain\Nina\Http\Controllers\Controller
{
    protected $type = 'article';

    use \MrJohnMain\Nina\Traits\Controller\Tag;
}
