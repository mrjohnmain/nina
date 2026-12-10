<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ShopEntities extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('shops', function ($table) {
            $table->increments('id');
            $table->string('identifier')->nullable()->index();
            $table->unsignedInteger('user_id')->nullable()->index();
            $table->unsignedInteger('currency_id')->nullable()->index();
            $table->string('name');
            $table->string('reference')->index();
            $table->text('content')->nullable();
            $table->boolean('active')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::table('products', function ($table) {
            $table->unsignedInteger('shop_id')->nullable()->index()->after('identifier');
        });

        Schema::table('categories', function ($table) {
            $table->unsignedInteger('shop_id')->nullable()->index()->after('id');
        });

        Schema::table('product_attribute_types', function ($table) {
            $table->unsignedInteger('shop_id')->nullable()->index()->after('id');
        });

        Schema::table('product_option_types', function ($table) {
            $table->unsignedInteger('shop_id')->nullable()->index()->after('id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('shop_id');
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn('shop_id');
        });

        Schema::table('product_attribute_types', function (Blueprint $table) {
            $table->dropColumn('shop_id');
        });

        Schema::table('product_option_types', function (Blueprint $table) {
            $table->dropColumn('shop_id');
        });

        Schema::drop('shops');
    }
}
