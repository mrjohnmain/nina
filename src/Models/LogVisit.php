<?php

namespace MrJohnMain\Nina\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * One look at one page, recorded by Library\Visits
 *
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class LogVisit extends Model
{
    public const UPDATED_AT = null;

    protected $guarded = ['id'];

    public function user()
    {
        return $this->belongsTo(User::class)->withTrashed();
    }

    protected $casts = ['found' => 'boolean', 'entry' => 'boolean'];
}
