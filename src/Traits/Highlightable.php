<?php

namespace MrJohnMain\Nina\Traits;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
trait Highlightable {

    /**
     * Scope a query to include only highlighted records.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeHighlighted($query)
    {
        return $query->where($this->getTable() . '.highlight', true);
    }

    /**
     * Scope a query to exclude highlighted records.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeUnhighlighted($query)
    {
        return $query->where($this->getTable() . '.highlight', false);
    }
}
