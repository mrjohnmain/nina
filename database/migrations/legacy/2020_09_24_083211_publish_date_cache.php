<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class PublishDateCache extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('publish_dates', function (Blueprint $table) {
            $table->increments('id');
            $table->date('published_at');
            $table->string('reference')->index();
            $table->integer('product_count')->default(0);
            $table->integer('post_count')->default(0);
            $table->integer('article_count')->default(0);
            $table->integer('unregistered_live_product_count')->default(0)->index(); //live and unregistered
            $table->integer('unregistered_live_post_count')->default(0)->index(); //live and unregistered
            $table->integer('unregistered_live_article_count')->default(0)->index(); //live and unregistered
            $table->integer('registered_live_article_count')->default(0)->index(); //effectively just live
            $table->integer('registered_live_product_count')->default(0)->index(); //effectively just live
            $table->integer('registered_live_post_count')->default(0)->index(); //effectively just live
            $table->timestamps();
        });

        Schema::create('article_publish_dates', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('article_id')->unsigned()->index();
            $table->integer('publish_date_id')->unsigned()->index();
        });

        Schema::create('product_publish_dates', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('product_id')->unsigned()->index();
            $table->integer('publish_date_id')->unsigned()->index();
        });

        Schema::create('post_publish_dates', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('post_id')->unsigned()->index();
            $table->integer('publish_date_id')->unsigned()->index();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::drop('publish_dates');
        Schema::drop('article_publish_dates');
        Schema::drop('product_publish_dates');
        Schema::drop('post_publish_dates');
    }
}
