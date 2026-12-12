<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * A short URL can stand alone, rather than belonging to a record.
 */
return new class extends Migration
{
    public function up()
    {
        Schema::table('urls', function (Blueprint $table) {
            $table->unsignedInteger('parent_id')->nullable()->change();
            $table->string('parent_type')->nullable()->change();
        });
    }

    /**
     * Rows with no parent could not go back, so this stays as it is.
     */
    public function down()
    {
    }
};
