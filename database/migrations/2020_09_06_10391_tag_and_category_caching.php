<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class TagAndCategoryCaching extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tags', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->string('reference')->index();
            $table->integer('product_count')->default(0);
            $table->integer('post_count')->default(0);
            $table->integer('article_count')->default(0);
            $table->integer('unregistered_live_product_count')->default(0)->index(); //live and unregistered
            $table->integer('unregistered_live_post_count')->default(0)->index(); //live and unregistered
            $table->integer('unregistered_live_article_count')->default(0)->index(); //live and unregistered
            $table->integer('registered_live_article_count')->default(0)->index();
            $table->integer('registered_live_product_count')->default(0)->index();
            $table->integer('registered_live_post_count')->default(0)->index();
            $table->timestamps();
        });

        Schema::table('article_tags', function (Blueprint $table) {
            $table->integer('tag_id')->nullable()->unsigned()->index()->after('article_id');
            $table->dropColumn('name');
        });

        Schema::table('product_tags', function (Blueprint $table) {
            $table->integer('tag_id')->nullable()->unsigned()->index()->after('product_id');
            $table->dropColumn('name');
        });

        Schema::table('post_tags', function (Blueprint $table) {
            $table->integer('tag_id')->nullable()->unsigned()->index()->after('post_id');
            $table->dropColumn('name');
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->integer('unregistered_live_product_count')->default(0)->after('article_count')->index();
            $table->integer('unregistered_live_post_count')->default(0)->after('unregistered_live_product_count')->index();
            $table->integer('unregistered_live_article_count')->default(0)->after('unregistered_live_post_count')->index();
            $table->integer('registered_live_product_count')->default(0)->after('unregistered_live_article_count')->index();
            $table->integer('registered_live_post_count')->default(0)->after('registered_live_product_count')->index();
            $table->integer('registered_live_article_count')->default(0)->after('registered_live_post_count')->index();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::drop('tags');
    }
}
