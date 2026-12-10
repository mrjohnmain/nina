<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class PageSubtitle extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('pages', function (Blueprint $table) {
            $table->text('subtitle')->nullable()->after('name');
        });
        Schema::table('articles', function (Blueprint $table) {
            $table->text('subtitle')->nullable()->after('name');
        });
        Schema::table('posts', function (Blueprint $table) {
            $table->text('subtitle')->nullable()->after('name');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('pages', function (Blueprint $table) {
            $table->dropColumn('subtitle');
        });
        Schema::table('articles', function (Blueprint $table) {
            $table->dropColumn('subtitle');
        });
        Schema::table('posts', function (Blueprint $table) {
            $table->dropColumn('subtitle');
        });
    }
}
