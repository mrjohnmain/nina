<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RegistrationTokenCategories extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('registration_token_categories', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('registration_token_id')->unsigned()->index();
            $table->integer('category_id')->unsigned()->index();
        });


        Schema::table('registration_tokens', function (Blueprint $table) {
            $table->boolean('all_categories')->default(false)->after('level');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::drop('registration_token_categories');

        Schema::table('registration_tokens', function (Blueprint $table) {
            $table->dropColumn('all_categories');
        });
    }
}
