<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ImageLinkTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('post_media', function ($table) {
            $table->increments('id');
            $table->unsignedInteger('post_id')->index()->nullable();
            $table->unsignedInteger('media_id')->index();
            $table->string('identifier')->nullable()->index();
            $table->string('size')->default('full');
        });

        Schema::create('page_media', function ($table) {
            $table->increments('id');
            $table->unsignedInteger('page_id')->index()->nullable();
            $table->unsignedInteger('media_id')->index();
            $table->string('identifier')->nullable()->index();
            $table->string('size')->default('full');
        });

        Schema::create('article_media', function ($table) {
            $table->increments('id');
            $table->unsignedInteger('article_id')->index()->nullable();
            $table->unsignedInteger('media_id')->index();
            $table->string('identifier')->nullable()->index();
            $table->string('size')->default('full');
        });

        Schema::create('gallery_media', function ($table) {
            $table->increments('id');
            $table->unsignedInteger('gallery_id')->index()->nullable();
            $table->unsignedInteger('media_id')->index();
            $table->string('identifier')->nullable()->index();
            $table->string('size')->default('full');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::drop('post_media');
        Schema::drop('page_media');
        Schema::drop('article_media');
        Schema::drop('gallery_media');
    }
}
