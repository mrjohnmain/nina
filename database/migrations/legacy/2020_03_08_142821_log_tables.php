<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class LogTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('log_categories', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('user_id')->unsigned()->index()->nullable();
            $table->integer('category_id')->unsigned()->index();
            $table->string('ip');
            $table->timestamps();

            $table->index(['created_at']);
            $table->index(['created_at', 'category_id']);
        });

        Schema::create('log_products', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('user_id')->unsigned()->index()->nullable();
            $table->integer('product_id')->unsigned()->index();
            $table->string('ip');
            $table->timestamps();

            $table->index(['created_at']);
            $table->index(['created_at', 'product_id']);
        });

        Schema::create('log_posts', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('user_id')->unsigned()->index()->nullable();
            $table->integer('post_id')->unsigned()->index();
            $table->string('ip');
            $table->timestamps();

            $table->index(['created_at']);
            $table->index(['created_at', 'post_id']);
        });

        Schema::create('log_access', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('user_id')->unsigned()->index()->nullable();
            $table->string('email')->nullable();
            $table->string('activity')->nullable();
            $table->string('message')->nullable();
            $table->string('ip');
            $table->boolean('success')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('log_categories');
        Schema::dropIfExists('log_products');
        Schema::dropIfExists('log_posts');
        Schema::dropIfExists('log_access');
    }
}
