<?php

namespace MrJohnMain\Nina\Traits;

use Illuminate\Support\Facades\Schema;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
trait Sequenced {

    /**
     * Override boot method to add default logic
     */
    public static function bootSequenced()
    {
        /*
         * Automatically set sequence field
         */
        static::creating(function ($record) {

            if(Schema::hasColumn($record->getTable(), 'sequence') && !$record->sequence) {
                $class = get_class($record);
                $record->sequence = $class::max('sequence') + 1;
            }
        });
    }

    /**
     * Scope a query to order by sequence columns.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeSequenced($query)
    {
        return $query->orderBy($this->getTable() . '.sequence', 'asc');
    }
}
