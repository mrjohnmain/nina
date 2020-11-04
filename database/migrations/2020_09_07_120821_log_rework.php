<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class LogRework extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('log_views', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('user_id')->unsigned()->index()->nullable();
            $table->integer('parent_id')->unsigned();
            $table->string('parent_type');
            $table->string('ip');
            $table->timestamps();

            $table->index(['created_at']);
            $table->index(['parent_id', 'parent_type']);
        });

        Schema::dropIfExists('log_posts');
        Schema::dropIfExists('log_products');
        Schema::dropIfExists('log_articles');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('log_views');

        Schema::create('log_products', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('user_id')->unsigned()->index();
            $table->integer('product_id')->unsigned()->index();
            $table->string('ip');
            $table->timestamps();

            $table->index(['created_at']);
            $table->index(['created_at', 'product_id']);
        });

        Schema::create('log_posts', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('user_id')->unsigned()->index();
            $table->integer('post_id')->unsigned()->index();
            $table->string('ip');
            $table->timestamps();

            $table->index(['created_at']);
            $table->index(['created_at', 'post_id']);
        });
    }
}
