<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin\Post;

class MediaController extends \MrJohnMain\Nina\Http\Controllers\Admin\NestedController
{
    use \MrJohnMain\Nina\Traits\Controller\Media;

    protected $type = 'post';
}
