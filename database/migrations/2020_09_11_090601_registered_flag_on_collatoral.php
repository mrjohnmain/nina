<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RegisteredFlagOnCollatoral extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->boolean('registered_only')->default(false)->after('registered');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->boolean('registered')->default(false)->after('featured');
            $table->boolean('registered_only')->default(false)->after('registered');
        });

        Schema::table('posts', function (Blueprint $table) {
            $table->boolean('registered')->default(false)->after('published_at');
            $table->boolean('registered_only')->default(false)->after('registered');
        });

        Schema::table('pages', function (Blueprint $table) {
            $table->boolean('registered')->default(false)->after('content');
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
        Schema::table('articles', function (Blueprint $table) {
            $table->dropColumn('registered_only');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('registered');
            $table->dropColumn('registered_only');
        });

        Schema::table('posts', function (Blueprint $table) {
            $table->dropColumn('registered');
            $table->dropColumn('registered_only');
        });

        Schema::table('pages', function (Blueprint $table) {
            $table->dropColumn('registered');
            $table->dropColumn('registered_only');
        });
    }
}
