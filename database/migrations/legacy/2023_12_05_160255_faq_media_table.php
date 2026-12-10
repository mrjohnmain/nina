<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class FaqMediaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('faq_media', function ($table) {
            $table->increments('id');
            $table->unsignedInteger('faq_id')->nullable()->index();
            $table->unsignedInteger('media_id')->index();
            $table->string('identifier')->nullable()->index();
            $table->string('size')->default('full');
        });

        Schema::create('form_media', function ($table) {
            $table->increments('id');
            $table->unsignedInteger('form_id')->nullable()->index();
            $table->unsignedInteger('media_id')->index();
            $table->string('identifier')->nullable()->index();
            $table->string('size')->default('full');
        });

        Schema::table('faqs', function (Blueprint $table) {
            $table->string('identifier')->after('id')->nullable()->index();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::drop('faq_media');
        Schema::drop('form_media');

        Schema::table('faqs', function (Blueprint $table) {
            $table->dropColumn('identifier');
        });
    }
}
