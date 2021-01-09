<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ContentNullable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->text('content')->nullable()->change();
        });
        Schema::table('articles', function (Blueprint $table) {
            $table->text('content')->nullable()->change();
        });
        Schema::table('pages', function (Blueprint $table) {
            $table->text('content')->nullable()->change();
        });
        Schema::table('forms', function (Blueprint $table) {
            $table->text('content')->nullable()->change();
        });
        Schema::table('faqs', function (Blueprint $table) {
            $table->text('content')->nullable()->change();
        });
        Schema::table('information', function (Blueprint $table) {
            $table->text('content')->nullable()->change();
        });
        Schema::table('text', function (Blueprint $table) {
            $table->text('content')->nullable()->change();
        });
        Schema::table('forms', function (Blueprint $table) {
            $table->text('content')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
    }
}
