<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class MediaFeaturedFlag extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('faq_media', function ($table) {
            $table->boolean('featured')->default(false)->after('size');
        });
        Schema::table('form_media', function ($table) {
            $table->boolean('featured')->default(false)->after('size');
        });
        Schema::table('post_media', function ($table) {
            $table->boolean('featured')->default(false)->after('size');
        });
        Schema::table('page_media', function ($table) {
            $table->boolean('featured')->default(false)->after('size');
        });
        Schema::table('article_media', function ($table) {
            $table->boolean('featured')->default(false)->after('size');
        });
        Schema::table('gallery_media', function ($table) {
            $table->boolean('featured')->default(false)->after('size');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('faq_media', function (Blueprint $table) {
            $table->dropColumn('featured');
        });
        Schema::table('form_media', function (Blueprint $table) {
            $table->dropColumn('featured');
        });
        Schema::table('post_media', function (Blueprint $table) {
            $table->dropColumn('featured');
        });
        Schema::table('page_media', function (Blueprint $table) {
            $table->dropColumn('featured');
        });
        Schema::table('article_media', function (Blueprint $table) {
            $table->dropColumn('featured');
        });
        Schema::table('gallery_media', function (Blueprint $table) {
            $table->dropColumn('featured');
        });
    }
}
