<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CategoryReference extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->string('reference')->after('name')->index();
        });

        Schema::table('posts', function (Blueprint $table) {
            $table->index('reference');
        });

        Schema::table('pages', function (Blueprint $table) {
            $table->index('reference');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->index('reference');
        });

        Schema::table('articles', function (Blueprint $table) {
            $table->index('reference');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->integer('vat_rate_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn('reference');
        });
    }
}
