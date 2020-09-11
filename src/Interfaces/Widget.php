<?php

namespace MrJohnMain\Nina\Interfaces;

use MrJohnMain\Nina\Models\Base;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
interface Widget
{
    public function __construct(Base $model);
    public function process();
    public function render();
    public static function load($reference);
}