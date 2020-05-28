<?php

namespace MrJohnMain\Nina\Traits;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
trait Featurable {

    /**
     * Scope a query to include only featured records.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeFeatured($query)
    {
        return $query->where($this->getTable() . '.featured', true);
    }

    /**
     * Scope a query to exclude featured records.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeUnfeatured($query)
    {
        return $query->where($this->getTable() . '.featured', false);
    }
}
