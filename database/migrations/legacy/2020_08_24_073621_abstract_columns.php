<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AbstractColumns extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->text('abstract')->after('reference')->nullable();
        });
        Schema::table('posts', function (Blueprint $table) {
            $table->text('abstract')->after('reference')->nullable();
        });
        Schema::table('pages', function (Blueprint $table) {
            $table->text('abstract')->after('reference')->nullable();
        });
        Schema::table('products', function (Blueprint $table) {
            $table->text('abstract')->after('reference')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->dropColumn('abstract');
        });
        Schema::table('posts', function (Blueprint $table) {
            $table->dropColumn('abstract');
        });
        Schema::table('pages', function (Blueprint $table) {
            $table->dropColumn('abstract');
        });
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('abstract');
        });
    }
}
