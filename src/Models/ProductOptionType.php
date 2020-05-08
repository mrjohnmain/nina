<?php

namespace MrJohnMain\Nina\Models;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class ProductOptionType extends Base
{
    use \MrJohnMain\Nina\Traits\Active;
    use \Illuminate\Database\Eloquent\SoftDeletes;

    /*
     * Product option relationship
     */
    public function options() {
        return $this->hasMany(ProductOption::class);
    }

    /*
     * Product option relationship
     */
    public function values() {
        return $this->hasMany(ProductOptionTypeValue::class);
    }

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
