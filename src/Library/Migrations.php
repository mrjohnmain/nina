<?php

namespace MrJohnMain\Nina\Library;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Migrations {

    /** The first of the old migrations, which every site that ran them still has a record of. */
    private const OLD_HISTORY_MARKER = '2014_10_12_000000_create_users_table';

    /**
     * Check whether this database was built from the old migrations and has not been adopted.
     * The baseline leaves these alone, as Composer runs migrate straight after updating.
     * @return boolean
     */
    public static function onOldHistory() {
        return Schema::hasTable('migrations') && DB::table('migrations')->where('migration', self::OLD_HISTORY_MARKER)->exists();
    }
}
