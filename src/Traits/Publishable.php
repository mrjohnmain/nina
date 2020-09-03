<?php

namespace MrJohnMain\Nina\Traits;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
trait Publishable {

    /**
     * Scope a query to only include live records.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeLive($query)
    {
        return $query->active()->where($this->getTable() . '.published_at', '<=', now());
    }

    /**
     * Scope a query to only include not live records.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeNotLive($query)
    {
        return $query->where(function($where) {
                    return $where->where($this->getTable() . '.published_at', '>', now())
                                    ->orWhere($this->getTable() . '.active', false);
                });
    }
}
