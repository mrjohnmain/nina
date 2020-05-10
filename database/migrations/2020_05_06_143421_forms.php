<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class Forms extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('forms', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('user_id')->unsigned()->index();
            $table->string('name');
            $table->string('reference')->index();
            $table->text('content')->nullable();
            $table->boolean('active')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('form_fields', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('form_id')->unsigned()->index();
            $table->string('name');
            $table->string('reference')->index();
            $table->string('placeholder');
            $table->string('type')->default('text');
            $table->text('content')->nullable();
            $table->boolean('required')->default(false);
            $table->boolean('numeric')->default(false);
            $table->boolean('email')->default(false);
            $table->boolean('active')->default(false);
            $table->integer('sequence')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('responses', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('form_id')->unsigned()->index();
            $table->string('ip')->index();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('response_values', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('form_field_id')->unsigned()->index();
            $table->integer('response_id')->unsigned()->index();
            $table->text('value')->index();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropColumn('forms');
        Schema::dropColumn('form_fields');
        Schema::dropColumn('responses');
        Schema::dropColumn('response_values');
    }
}
