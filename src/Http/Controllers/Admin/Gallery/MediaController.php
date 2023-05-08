<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin\Gallery;

class MediaController extends \MrJohnMain\Nina\Http\Controllers\Admin\NestedController
{
    use \MrJohnMain\Nina\Traits\Controller\Media;

    protected $type = 'gallery';
}
