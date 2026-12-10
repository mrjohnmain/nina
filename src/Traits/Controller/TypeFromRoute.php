<?php

namespace MrJohnMain\Nina\Traits\Controller;

/**
 * For a controller shared by several record types, which each route says which it is
 * through the component group it sits in.
 *
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
trait TypeFromRoute {

    protected $type;

    public function __construct()
    {
        parent::__construct();

        $this->type = request()->route()?->getAction('record_type');
    }
}
