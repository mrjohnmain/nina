<?php
namespace MrJohnMain\Nina\Library;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Table {

    protected static $tables = [];

    /**
     * Fillable columns
     * @param \MrJohnMain\Nina\Base $record Record
     * @return array
     */
    public static function columns($record) {
        $table = $record->getTable();

        if(empty(self::$tables[$table]))
            self::$tables[$table] = \Schema::connection($record->getConnection()->getName())->getColumnListing($table);

        return self::$tables[$table];
    }

    /**
     * Has column
     * @param \MrJohnMain\Nina\Base $record Record
     * @param string $column Column
     * @return boolean
     */
    public static function hasColumn($record, $column) {
        $columns = self::columns($record);

        return array_search($column, $columns);
    }
}