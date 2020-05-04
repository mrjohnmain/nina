<?php

namespace MrJohnMain\Nina\Models;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class ProductAttributeType extends Base
{
    use \MrJohnMain\Nina\Traits\Active;
    use \Illuminate\Database\Eloquent\SoftDeletes;

    /**
     * Scope a query to sorty by name
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('name', 'asc');
    }
}
