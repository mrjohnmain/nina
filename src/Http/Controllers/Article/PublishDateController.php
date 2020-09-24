<?php

namespace MrJohnMain\Nina\Http\Controllers\Post;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PublishDateController extends \MrJohnMain\Nina\Http\Controllers\Controller
{
    protected $type = 'article';

    use \MrJohnMain\Nina\Traits\Controller\PublishDate;
}
