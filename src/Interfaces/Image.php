<?php

namespace MrJohnMain\Nina\Interfaces;

use Illuminate\Http\Request;
use MrJohnMain\Nina\Models\Base;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
interface Image
{
    public function hasFile();
    public function getPathAttribute();
    public function getBasenameAttribute();
    public function cache($path);
}