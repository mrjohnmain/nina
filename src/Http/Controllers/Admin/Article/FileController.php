<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin\Article;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class FileController extends \MrJohnMain\Nina\Http\Controllers\Controller
{
    use \MrJohnMain\Nina\Traits\Controller\FileAdmin;

    protected $type = 'article';
}