<?php

namespace MrJohnMain\Nina\Models;

use Stancl\Tenancy\Database\Concerns\BelongsToTenant;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Subscription extends Base
{
    use BelongsToTenant;
    use \MrJohnMain\Nina\Traits\Ownable;

    protected $casts = ['ends_at' => 'datetime', 'trial_ends_at' => 'datetime'];
}
