<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ProductPublishedAt extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('products', function (Blueprint $table) {
            $table->timestamp('published_at')->nullable()->after('content');

            $table->index(['published_at', 'active']);
        });

        Schema::table('pages', function (Blueprint $table) {
            $table->timestamp('published_at')->nullable()->after('content');

            $table->index(['published_at', 'active']);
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
            $table->dropColumn('published_at');
        });

        Schema::table('pages', function (Blueprint $table) {
            $table->dropColumn('published_at');
        });
    }
}
