<?php
namespace App\Library;

class Table {

    protected static $tables = [];

    /**
     * Fillable columns
     * @param \App\Model\Base $record Record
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
     * @param \App\Model\Base $record Record
     * @param string $column Column
     * @return boolean
     */
    public static function hasColumn($record, $column) {
        $columns = self::columns($record);

        return array_search($column, $columns);
    }
}