<?php

namespace App;

class Category extends Base
{
    use \Illuminate\Database\Eloquent\SoftDeletes;

    /**
     * Scope a query to only include active records.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    /**
     * Scope a query to use sequence
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeSequenced($query)
    {
        return $query->orderBy('sequence', 'asc');
    }
}
