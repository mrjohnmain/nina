<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin\Article;

class MediaController extends \MrJohnMain\Nina\Http\Controllers\Admin\NestedController
{
    use \MrJohnMain\Nina\Traits\Controller\Media;

    protected $type = 'article';
}
