<?php

namespace MrJohnMain\Nina\Traits;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
trait Active {

    /**
     * Scope a query to only include active records.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeActive($query)
    {
        return $query->where($this->getTable() . '.active', true);
    }

    /**
     * Scope a query to only include inactive records.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeInactive($query)
    {
        return $query->where($this->getTable() . '.active', false);
    }
}
