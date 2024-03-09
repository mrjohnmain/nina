<?php

namespace MrJohnMain\Nina\Models;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Release extends Base
{
    protected $casts = ['completed_at' => 'datetime', 'created_at' => 'datetime', 'updated_at' => 'datetime'];
}
