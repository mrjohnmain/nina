<?php

namespace MrJohnMain\Nina\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * The widgets someone has chosen for their dashboard, in order, each with a key and width
 *
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class DashboardLayout extends Model
{
    protected $guarded = ['id'];

    protected $casts = ['widgets' => 'array'];
}
