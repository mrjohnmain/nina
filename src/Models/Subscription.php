<?php

namespace MrJohnMain\Nina\Models;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Subscription extends Base
{
    use \MrJohnMain\Nina\Traits\Ownable;

    protected $casts = ['ends_at' => 'datetime', 'trial_ends_at' => 'datetime'];
}
