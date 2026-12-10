<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class IdentifierColumns extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->string('identifier')->after('id')->nullable()->index();
        });
        Schema::table('posts', function (Blueprint $table) {
            $table->string('identifier')->after('id')->nullable()->index();
        });
        Schema::table('pages', function (Blueprint $table) {
            $table->string('identifier')->after('id')->nullable()->index();
        });
        Schema::table('products', function (Blueprint $table) {
            $table->string('identifier')->after('id')->nullable()->index();
        });
        Schema::table('images', function (Blueprint $table) {
            $table->string('imageable_identifier')->after('imageable_id')->nullable()->index();

            $table->index(['imageable_identifier', 'type']);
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
            $table->dropColumn('identifier');
        });
        Schema::table('posts', function (Blueprint $table) {
            $table->dropColumn('identifier');
        });
        Schema::table('pages', function (Blueprint $table) {
            $table->dropColumn('identifier');
        });
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('identifier');
        });
        Schema::table('images', function (Blueprint $table) {
            $table->dropColumn('imageable_identifier');
        });
    }
}
