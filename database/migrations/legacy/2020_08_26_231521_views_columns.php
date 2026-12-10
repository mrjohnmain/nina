<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ViewsColumns extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->integer('views')->after('registered')->default(0);
        });
        Schema::table('posts', function (Blueprint $table) {
            $table->integer('views')->after('published_at')->default(0);
        });
        Schema::table('pages', function (Blueprint $table) {
            $table->integer('views')->after('content')->default(0);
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
            $table->dropColumn('views');
        });
        Schema::table('posts', function (Blueprint $table) {
            $table->dropColumn('views');
        });
        Schema::table('pages', function (Blueprint $table) {
            $table->dropColumn('views');
        });
    }
}
