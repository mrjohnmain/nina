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
        Schema::table('products', function (Blueprint $table) {
            $table->boolean('registered')->default(false)->after('featured');
        });

        Schema::table('posts', function (Blueprint $table) {
            $table->boolean('registered')->default(false)->after('published_at');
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
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('registered');
        });

        Schema::table('posts', function (Blueprint $table) {
            $table->dropColumn('registered');
        });

        Schema::table('pages', function (Blueprint $table) {
            $table->dropColumn('registered');
            $table->dropColumn('registered_only');
        });
    }
}
