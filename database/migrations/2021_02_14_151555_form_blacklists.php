<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class FormBlacklists extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('form_blacklists', function ($table) {
            $table->increments('id');
            $table->integer('form_id')->unsigned()->index()->nullable();
            $table->string('pattern');
            $table->timestamps();
        });

        Schema::table('form_responses', function ($table) {
            $table->boolean('blacklist')->default(false)->after('ip');
            $table->index(['id', 'form_id', 'blacklist']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::drop('form_blacklists');

        Schema::table('form_responses', function ($table) {
            $table->dropColumn('blacklist');
        });
    }
}
