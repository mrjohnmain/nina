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

        Schema::create('products', function (Blueprint $table) {
            $table->increments('id');
            $table->string('identifier')->nullable();
            $table->unsignedInteger('shop_id')->nullable();
            $table->integer('vat_rate_id')->nullable();
            $table->string('name');
            $table->string('reference');
            $table->text('abstract')->nullable();
            $table->text('content')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->integer('quantity')->default(0);
            $table->integer('cost')->default(0);
            $table->boolean('featured')->default(false);
            $table->boolean('registered')->default(false);
            $table->boolean('registered_only')->default(false);
            $table->integer('views')->default(0);
            $table->boolean('active')->default(false);
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();

            $table->index(['identifier'], 'products_identifier_index');
            $table->index(['published_at', 'active'], 'products_published_at_active_index');
            $table->index(['reference'], 'products_reference_index');
            $table->index(['shop_id'], 'products_shop_id_index');
            $table->index(['vat_rate_id'], 'products_vat_rate_id_index');
            $table->index(['views'], 'products_views_index');
        });

        Schema::create('product_categories', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('product_id');
            $table->unsignedInteger('category_id');

            $table->unique(['product_id', 'category_id'], 'product_categories_4edab531_unique');
            $table->index(['category_id'], 'product_categories_category_id_index');
            $table->index(['product_id'], 'product_categories_product_id_index');
        });

        Schema::create('product_publish_dates', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('product_id');
            $table->unsignedInteger('publish_date_id');

            $table->index(['product_id'], 'product_publish_dates_product_id_index');
            $table->index(['publish_date_id'], 'product_publish_dates_publish_date_id_index');
        });

        Schema::create('product_tags', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('product_id');
            $table->unsignedInteger('tag_id')->nullable();
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();

            $table->unique(['product_id', 'tag_id'], 'product_tags_6bf1a3fd_unique');
            $table->index(['product_id'], 'product_tags_product_id_index');
            $table->index(['tag_id'], 'product_tags_tag_id_index');
        });

        Schema::create('product_related', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('product_one_id');
            $table->unsignedInteger('product_two_id');

            $table->unique(['product_one_id', 'product_two_id'], 'product_related_623b40e7_unique');
            $table->index(['product_one_id'], 'product_related_product_one_id_index');
            $table->index(['product_two_id'], 'product_related_product_two_id_index');
        });

        Schema::create('product_attributes', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('product_id');
            $table->unsignedInteger('product_attribute_type_id');
            $table->text('content')->nullable();
            $table->integer('cost')->default(0);
            $table->boolean('active')->default(false);
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();

            $table->index(['product_attribute_type_id'], 'product_attributes_product_attribute_type_id_index');
            $table->index(['product_id'], 'product_attributes_product_id_index');
        });

        Schema::create('product_attribute_types', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('shop_id')->nullable();
            $table->string('name');
            $table->string('reference');
            $table->text('content')->nullable();
            $table->boolean('highlight')->default(false);
            $table->boolean('active')->default(false);
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();

            $table->index(['highlight'], 'product_attribute_types_highlight_index');
            $table->index(['shop_id'], 'product_attribute_types_shop_id_index');
        });

        Schema::create('product_options', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('product_id');
            $table->unsignedInteger('product_option_type_id');
            $table->unsignedInteger('product_option_type_value_id');
            $table->text('content')->nullable();
            $table->integer('quantity')->default(0);
            $table->integer('cost')->default(0);
            $table->boolean('active')->default(false);
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();

            $table->index(['product_id'], 'product_options_product_id_index');
            $table->index(['product_option_type_id'], 'product_options_product_option_type_id_index');
            $table->index(['product_option_type_value_id'], 'product_options_product_option_type_value_id_index');
        });

        Schema::create('product_option_types', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('shop_id')->nullable();
            $table->string('name');
            $table->string('reference');
            $table->text('content')->nullable();
            $table->boolean('highlight')->default(false);
            $table->boolean('active')->default(false);
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();

            $table->index(['highlight'], 'product_option_types_highlight_index');
            $table->index(['shop_id'], 'product_option_types_shop_id_index');
        });

        Schema::create('product_option_type_values', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('product_option_type_id');
            $table->string('name');
            $table->string('reference');
            $table->text('content')->nullable();
            $table->boolean('active')->default(false);
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();

            $table->index(['product_option_type_id'], 'product_option_type_values_product_option_type_id_index');
        });

        Schema::create('purchase_urls', function (Blueprint $table) {
            $table->increments('id');
            $table->string('purchasable_type');
            $table->unsignedBigInteger('purchasable_id');
            $table->string('url');
            $table->string('label')->nullable();
            $table->boolean('active')->default(false);
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();

            $table->index(['purchasable_type', 'purchasable_id'], 'purchase_urls_purchasable_type_purchasable_id_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('purchase_urls');
        Schema::dropIfExists('product_option_type_values');
        Schema::dropIfExists('product_option_types');
        Schema::dropIfExists('product_options');
        Schema::dropIfExists('product_attribute_types');
        Schema::dropIfExists('product_attributes');
        Schema::dropIfExists('product_related');
        Schema::dropIfExists('product_tags');
        Schema::dropIfExists('product_publish_dates');
        Schema::dropIfExists('product_categories');
        Schema::dropIfExists('products');
    }
};
