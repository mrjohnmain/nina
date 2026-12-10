<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (\MrJohnMain\Nina\Library\Migrations::onOldHistory()) {
            return;
        }

        Schema::create('baskets', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('user_id')->nullable();
            $table->unsignedInteger('order_id')->nullable();
            $table->timestamp('ordered_at')->nullable();
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();

            $table->index(['order_id'], 'baskets_order_id_index');
            $table->index(['user_id'], 'baskets_user_id_index');
        });

        Schema::create('basket_items', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('product_id');
            $table->unsignedInteger('product_option_id')->nullable();
            $table->unsignedInteger('vat_rate_id');
            $table->integer('quantity')->default(1);
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();

            $table->index(['product_id'], 'basket_items_product_id_index');
            $table->index(['product_option_id'], 'basket_items_product_option_id_index');
            $table->index(['vat_rate_id'], 'basket_items_vat_rate_id_index');
        });

        Schema::create('orders', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('user_id')->nullable();
            $table->unsignedInteger('currency_id');
            $table->unsignedInteger('voucher_id')->nullable();
            $table->unsignedInteger('address_id')->nullable();
            $table->string('reference');
            $table->integer('cost')->default(0);
            $table->decimal('exchange_rate', 10, 2)->default(1.00);
            $table->timestamp('ordered_at')->nullable();
            $table->timestamp('shipped_at')->nullable();
            $table->timestamp('charged_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();

            $table->index(['address_id'], 'orders_address_id_index');
            $table->index(['currency_id'], 'orders_currency_id_index');
            $table->index(['user_id'], 'orders_user_id_index');
            $table->index(['voucher_id'], 'orders_voucher_id_index');
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('product_id');
            $table->unsignedInteger('product_option_id')->nullable();
            $table->unsignedInteger('currency_id');
            $table->unsignedInteger('vat_rate_id');
            $table->string('name');
            $table->integer('quantity')->default(1);
            $table->integer('cost')->default(0);
            $table->decimal('exchange_rate', 10, 2)->default(1.00);
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();

            $table->index(['currency_id'], 'order_items_currency_id_index');
            $table->index(['product_id'], 'order_items_product_id_index');
            $table->index(['product_option_id'], 'order_items_product_option_id_index');
            $table->index(['vat_rate_id'], 'order_items_vat_rate_id_index');
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('user_id')->nullable();
            $table->unsignedInteger('order_id')->nullable();
            $table->unsignedInteger('currency_id');
            $table->string('reference');
            $table->integer('cost')->default(0);
            $table->decimal('exchange_rate', 10, 2)->default(1.00);
            $table->timestamp('charged_at')->nullable();
            $table->timestamp('refunded_at')->nullable();
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();

            $table->index(['currency_id'], 'payments_currency_id_index');
            $table->index(['order_id'], 'payments_order_id_index');
            $table->index(['user_id'], 'payments_user_id_index');
        });

        Schema::create('vat_rates', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->decimal('value', 10, 2)->default(0.00);
            $table->boolean('active')->default(false);
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();
        });

        Schema::create('vouchers', function (Blueprint $table) {
            $table->increments('id');
            $table->string('reference');
            $table->string('name');
            $table->decimal('value', 5, 2)->default(0.00);
            $table->boolean('percentage')->default(false);
            $table->timestamp('start_at')->nullable();
            $table->timestamp('end_at')->nullable();
            $table->timestamp('used_at')->nullable();
            $table->integer('max_uses')->default(0);
            $table->integer('uses')->default(0);
            $table->boolean('active')->default(false);
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();
        });

        Schema::create('currencies', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->string('symbol');
            $table->decimal('exchange_rate', 10, 2)->default(1.00);
            $table->boolean('active')->default(false);
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();
        });

        Schema::create('shops', function (Blueprint $table) {
            $table->increments('id');
            $table->string('identifier')->nullable();
            $table->unsignedInteger('user_id')->nullable();
            $table->unsignedInteger('currency_id')->nullable();
            $table->string('name');
            $table->string('reference');
            $table->text('content')->nullable();
            $table->boolean('active')->default(false);
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();

            $table->index(['currency_id'], 'shops_currency_id_index');
            $table->index(['identifier'], 'shops_identifier_index');
            $table->index(['reference'], 'shops_reference_index');
            $table->index(['user_id'], 'shops_user_id_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shops');
        Schema::dropIfExists('currencies');
        Schema::dropIfExists('vouchers');
        Schema::dropIfExists('vat_rates');
        Schema::dropIfExists('payments');
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('basket_items');
        Schema::dropIfExists('baskets');
    }
};
