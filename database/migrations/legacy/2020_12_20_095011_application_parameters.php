<?php

use Illuminate\Database\Migrations\Migration;

class ApplicationParameters extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('parameters', function ($table) {
            $table->increments('id')->unsigned();
            $table->morphs('parent');
            $table->string('key');
            $table->string('value')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::drop('parameters');
    }
}
