<?php

namespace MrJohnMain\Nina\Http\Controllers\Product;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PublishDateController extends \MrJohnMain\Nina\Http\Controllers\Controller
{
    protected $type = 'product';

    use \MrJohnMain\Nina\Traits\Controller\PublishDate;
}
