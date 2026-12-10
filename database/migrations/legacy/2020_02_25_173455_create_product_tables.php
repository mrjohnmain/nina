<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('baskets', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('user_id')->nullable()->unsigned()->index();
            $table->integer('order_id')->nullable()->unsigned()->index();
            $table->timestamp('ordered_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('basket_items', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('product_id')->unsigned()->index();
            $table->integer('product_option_id')->nullable()->unsigned()->index();
            $table->integer('vat_rate_id')->unsigned()->index();
            $table->integer('quantity')->default(1);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('categories', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('parent_id')->nullable()->unsigned()->index();
            $table->string('name');
            $table->text('content')->nullable();
            $table->boolean('active')->default(false);
            $table->integer('sequence')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('currencies', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->string('symbol');
            $table->decimal('exchange_rate', 10, 2)->default(1);
            $table->boolean('active')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('images', function (Blueprint $table) {
            $table->increments('id');
            $table->nullableMorphs('imageable');
            $table->string('type');
            $table->string('name')->nullable();
            $table->string('filename')->nullable();
            $table->boolean('active')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('orders', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('user_id')->nullable()->unsigned()->index();
            $table->integer('currency_id')->unsigned()->index();
            $table->string('reference');
            $table->integer('cost')->default(0);
            $table->decimal('exchange_rate', 10, 2)->default(1);
            $table->timestamp('ordered_at')->nullable();
            $table->timestamp('shipped_at')->nullable();
            $table->timestamp('charged_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('product_id')->unsigned()->index();
            $table->integer('product_option_id')->nullable()->unsigned()->index();
            $table->integer('currency_id')->unsigned()->index();
            $table->integer('vat_rate_id')->unsigned()->index();
            $table->string('name');
            $table->integer('quantity')->default(1);
            $table->integer('cost')->default(0);
            $table->decimal('exchange_rate', 10, 2)->default(1);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('user_id')->nullable()->unsigned()->index();
            $table->integer('order_id')->nullable()->unsigned()->index();
            $table->integer('currency_id')->unsigned()->index();
            $table->string('reference');
            $table->integer('cost')->default(0);
            $table->decimal('exchange_rate', 10, 2)->default(1);
            $table->timestamp('charged_at')->nullable();
            $table->timestamp('refunded_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('products', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('vat_rate_id')->unsigned()->index();
            $table->string('name');
            $table->string('reference');
            $table->text('content')->nullable();
            $table->integer('quantity')->default(0);
            $table->integer('cost')->default(0);
            $table->boolean('active')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('product_attributes', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('product_id')->unsigned()->index();
            $table->integer('product_attribute_type_id')->unsigned()->index();
            $table->text('content')->nullable();
            $table->integer('cost')->default(0);
            $table->boolean('active')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('product_attribute_types', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->string('reference');
            $table->text('content')->nullable();
            $table->boolean('active')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('product_categories', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('product_id')->unsigned()->index();
            $table->integer('category_id')->unsigned()->index();
        });

        Schema::create('product_option_types', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->string('reference');
            $table->text('content')->nullable();
            $table->boolean('active')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('product_option_type_values', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('product_option_type_id')->unsigned()->index();
            $table->string('name');
            $table->string('reference');
            $table->text('content')->nullable();
            $table->boolean('active')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('product_options', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('product_id')->unsigned()->index();
            $table->integer('product_option_type_id')->unsigned()->index();
            $table->integer('product_option_type_value_id')->unsigned()->index();
            $table->text('content')->nullable();
            $table->integer('quantity')->default(0);
            $table->integer('cost')->default(0);
            $table->boolean('active')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('vat_rates', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->decimal('value', 10, 2)->default(0);
            $table->boolean('active')->default(false);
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
        Schema::dropIfExists('baskets');
        Schema::dropIfExists('basket_items');
        Schema::dropIfExists('categories');
        Schema::dropIfExists('currencies');
        Schema::dropIfExists('images');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('payments');
        Schema::dropIfExists('products');
        Schema::dropIfExists('product_attributes');
        Schema::dropIfExists('product_categories');
        Schema::dropIfExists('product_options');
        Schema::dropIfExists('product_attribute_types');
        Schema::dropIfExists('product_option_types');
        Schema::dropIfExists('product_option_type_values');
        Schema::dropIfExists('vat_rates');
    }
}
