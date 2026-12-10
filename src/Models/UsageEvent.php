<?php

namespace MrJohnMain\Nina\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * One use of something metered by a plan, kept apart from the logs so that logs can
 * be cleared without resetting anyone's allowance.
 */
class UsageEvent extends Model
{
    public const UPDATED_AT = null;

    protected $guarded = ['id'];
}
