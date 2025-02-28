<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class NullableIps extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('log_access', function ($table) {
            $table->string('ip')->nullable()->change();
        });

        Schema::table('log_activity', function ($table) {
            $table->string('ip')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
    }
}