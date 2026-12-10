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

            if(\MrJohnMain\Nina\Library\Table::hasColumn($record, 'sequence') && !$record->sequence) {
                // Set $sequence_parent to number records within their parent, rather than scanning every row
                $query = $record::query();

                if($record->sequence_parent ?? null) {
                    $query->where($record->sequence_parent, $record->{$record->sequence_parent});
                }

                $record->sequence = $query->max('sequence') + 1;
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
