<?php

namespace MrJohnMain\Nina\Traits;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
trait Permissionable {

    /**
     * Scope a query to only include permitted records.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopePermitted($query)
    {
        if(\Auth::check())
            return $query;

        return $query->where($this->getTable() . '.registered', false);
    }
}
