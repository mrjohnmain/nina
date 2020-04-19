<?php

namespace App;

class ProductAttributeType extends Base
{
    use \App\Trt\Active;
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
