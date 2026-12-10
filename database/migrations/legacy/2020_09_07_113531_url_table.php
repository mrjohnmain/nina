<?php

use Illuminate\Database\Migrations\Migration;

class UrlTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('urls', function ($table) {
            $table->increments('id')->unsigned();
            $table->integer('parent_id')->unsigned();
            $table->string('parent_type');
            $table->string('code')->index();
            $table->string('url')->index();
            $table->timestamps();

            $table->index(['parent_id', 'parent_type']);
        });

        Schema::create('log_urls', function ($table) {
            $table->increments('id')->unsigned();
            $table->integer('user_id')->unsigned()->index()->nullable();
            $table->integer('url_id')->unsigned()->index();
            $table->string('ip');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::drop('urls');
        Schema::drop('log_urls');
    }
}
