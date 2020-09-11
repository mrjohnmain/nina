<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class VisibleUnregisteredFlagOnCollatoral extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('products', function (Blueprint $table) {
            $table->boolean('registered_only')->default(false)->after('featured');
        });

        Schema::table('posts', function (Blueprint $table) {
            $table->boolean('registered_only')->default(false)->after('published_at');
        });

        Schema::table('articles', function (Blueprint $table) {
            $table->boolean('registered_only')->default(false)->after('registered');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('registered_only');
        });

        Schema::table('posts', function (Blueprint $table) {
            $table->dropColumn('registered_only');
        });

        Schema::table('articles', function (Blueprint $table) {
            $table->dropColumn('registered_only');
        });
    }
}
