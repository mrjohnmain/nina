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

        Schema::create('users', function (Blueprint $table) {
            $table->id('id');
            $table->string('name');
            $table->string('alias')->nullable();
            $table->string('role')->nullable();
            $table->string('email');
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password')->nullable();
            $table->string('remember_token', 100)->nullable();
            $table->integer('level')->default(0);
            $table->boolean('all_categories')->default(false);
            $table->boolean('notifications')->default(false);
            $table->boolean('active')->default(false);
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();

            $table->unique(['email'], 'users_email_unique');
        });

        Schema::create('password_resets', function (Blueprint $table) {
            $table->string('email');
            $table->string('token');
            $table->timestamp('created_at')->nullable();

            $table->index(['email'], 'password_resets_email_index');
        });

        Schema::create('failed_jobs', function (Blueprint $table) {
            $table->id('id');
            $table->text('connection');
            $table->text('queue');
            $table->longText('payload');
            $table->longText('exception');
            $table->timestamp('failed_at')->useCurrent();
        });

        Schema::create('notifications', function (Blueprint $table) {
            $table->char('id', 36);
            $table->string('type');
            $table->string('notifiable_type');
            $table->unsignedBigInteger('notifiable_id');
            $table->text('data');
            $table->timestamp('read_at')->nullable();
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();

            $table->index(['notifiable_type', 'notifiable_id'], 'notifications_notifiable_type_notifiable_id_index');
            $table->primary(['id']);
        });

        Schema::create('addresses', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('user_id');
            $table->string('line_1')->nullable();
            $table->string('line_2')->nullable();
            $table->string('town')->nullable();
            $table->string('county')->nullable();
            $table->string('postcode')->nullable();
            $table->string('email')->nullable();
            $table->string('telephone_home')->nullable();
            $table->string('telephone_mobile')->nullable();
            $table->boolean('billing')->default(false);
            $table->boolean('delivery')->default(false);
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();

            $table->index(['user_id'], 'addresses_user_id_index');
        });

        Schema::create('parameters', function (Blueprint $table) {
            $table->increments('id');
            $table->string('parent_type');
            $table->unsignedBigInteger('parent_id');
            $table->string('key');
            $table->string('value')->nullable();
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();

            $table->unique(['parent_type', 'parent_id', 'key'], 'parameters_b0c18f16_unique');
            $table->index(['parent_type', 'parent_id'], 'parameters_parent_type_parent_id_index');
        });

        Schema::create('permissions', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('user_id')->nullable();
            $table->string('key');
            $table->boolean('granted')->default(false);
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();

            $table->index(['user_id'], 'permissions_user_id_index');
            $table->index(['user_id', 'key'], 'permissions_user_id_key_index');
        });

        Schema::create('settings', function (Blueprint $table) {
            $table->increments('id');
            $table->string('key');
            $table->string('type')->default('text');
            $table->text('value')->nullable();
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();

            $table->unique(['key'], 'settings_3c6e0b8a_unique');
            $table->index(['key'], 'settings_key_index');
        });

        Schema::create('information', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->string('reference');
            $table->text('content')->nullable();
            $table->boolean('active')->default(false);
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();

            $table->index(['reference', 'active'], 'information_reference_active_index');
        });

        Schema::create('text', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('user_id')->nullable();
            $table->string('reference');
            $table->string('name');
            $table->text('content')->nullable();
            $table->boolean('active')->default(false);
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();

            $table->index(['reference', 'active'], 'text_reference_active_index');
            $table->index(['reference'], 'text_reference_index');
            $table->index(['user_id'], 'text_user_id_index');
        });

        Schema::create('log_access', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('user_id')->nullable();
            $table->string('email')->nullable();
            $table->string('activity')->nullable();
            $table->string('message')->nullable();
            $table->string('ip')->nullable();
            $table->string('device')->nullable();
            $table->string('platform')->nullable();
            $table->string('browser')->nullable();
            $table->string('browser_version')->nullable();
            $table->string('platform_version')->nullable();
            $table->boolean('success')->default(true);
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();

            $table->index(['user_id'], 'log_access_user_id_index');
        });

        Schema::create('log_activity', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('user_id')->nullable();
            $table->string('path');
            $table->string('ip')->nullable();
            $table->string('device')->nullable();
            $table->string('platform')->nullable();
            $table->string('platform_version')->nullable();
            $table->string('browser')->nullable();
            $table->string('browser_version')->nullable();
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();

            $table->index(['user_id'], 'log_activity_user_id_index');
        });

        Schema::create('log_categories', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('user_id')->nullable();
            $table->unsignedInteger('category_id');
            $table->string('ip');
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();

            $table->index(['category_id'], 'log_categories_category_id_index');
            $table->index(['created_at', 'category_id'], 'log_categories_created_at_category_id_index');
            $table->index(['created_at'], 'log_categories_created_at_index');
            $table->index(['user_id'], 'log_categories_user_id_index');
        });

        Schema::create('log_commands', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('user_id')->nullable();
            $table->string('command')->nullable();
            $table->string('status_code')->nullable();
            $table->longText('response')->nullable();
            $table->boolean('success')->default(false);
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();

            $table->index(['user_id'], 'log_commands_user_id_index');
        });

        Schema::create('log_urls', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('user_id')->nullable();
            $table->unsignedInteger('url_id');
            $table->string('ip');
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();

            $table->index(['url_id'], 'log_urls_url_id_index');
            $table->index(['user_id'], 'log_urls_user_id_index');
        });

        Schema::create('log_views', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('user_id')->nullable();
            $table->unsignedInteger('parent_id');
            $table->string('parent_type');
            $table->string('ip');
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();

            $table->index(['created_at'], 'log_views_created_at_index');
            $table->index(['parent_id', 'parent_type'], 'log_views_parent_id_parent_type_index');
            $table->index(['user_id'], 'log_views_user_id_index');
        });

        Schema::create('urls', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('parent_id');
            $table->string('parent_type');
            $table->string('code');
            $table->string('url');
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();

            $table->index(['code'], 'urls_code_index');
            $table->index(['parent_id', 'parent_type'], 'urls_parent_id_parent_type_index');
            $table->index(['url'], 'urls_url_index');
        });

        Schema::create('images', function (Blueprint $table) {
            $table->increments('id');
            $table->string('imageable_type')->nullable();
            $table->unsignedBigInteger('imageable_id')->nullable();
            $table->string('imageable_identifier')->nullable();
            $table->string('type');
            $table->string('name')->nullable();
            $table->string('filename')->nullable();
            $table->string('reference')->nullable();
            $table->boolean('media')->default(false);
            $table->boolean('active')->default(false);
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();

            $table->index(['imageable_identifier'], 'images_imageable_identifier_index');
            $table->index(['imageable_identifier', 'type'], 'images_imageable_identifier_type_index');
            $table->index(['imageable_type', 'imageable_id'], 'images_imageable_type_imageable_id_index');
            $table->index(['reference'], 'images_reference_index');
        });

        Schema::create('image_cache', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('image_id')->nullable();
            $table->string('url');
            $table->string('path');
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();

            $table->index(['image_id'], 'image_cache_image_id_index');
            $table->index(['url'], 'image_cache_url_index');
        });

        Schema::create('files', function (Blueprint $table) {
            $table->increments('id');
            $table->string('fileable_type');
            $table->unsignedBigInteger('fileable_id');
            $table->string('type');
            $table->string('name')->nullable();
            $table->string('filename')->nullable();
            $table->boolean('active')->default(false);
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();

            $table->index(['fileable_type', 'fileable_id'], 'files_fileable_type_fileable_id_index');
        });

        Schema::create('media', function (Blueprint $table) {
            $table->increments('id');
            $table->string('identifier')->nullable();
            $table->string('name');
            $table->string('reference');
            $table->text('content')->nullable();
            $table->boolean('active')->default(false);
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();

            $table->index(['identifier'], 'media_identifier_index');
            $table->index(['reference'], 'media_reference_index');
        });

        Schema::create('categories', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('shop_id')->nullable();
            $table->unsignedInteger('parent_id')->nullable();
            $table->string('name');
            $table->string('hierarchical_name')->nullable();
            $table->string('reference');
            $table->text('content')->nullable();
            $table->boolean('product')->default(false);
            $table->boolean('post')->default(false);
            $table->boolean('article')->default(false);
            $table->integer('product_count')->default(0);
            $table->integer('post_count')->default(0);
            $table->integer('article_count')->default(0);
            $table->integer('unregistered_live_product_count')->default(0);
            $table->integer('unregistered_live_post_count')->default(0);
            $table->integer('unregistered_live_article_count')->default(0);
            $table->integer('registered_live_product_count')->default(0);
            $table->integer('registered_live_post_count')->default(0);
            $table->integer('registered_live_article_count')->default(0);
            $table->boolean('registered')->default(false);
            $table->boolean('active')->default(false);
            $table->integer('sequence')->default(0);
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();

            $table->index(['parent_id'], 'categories_parent_id_index');
            $table->index(['reference'], 'categories_reference_index');
            $table->index(['shop_id'], 'categories_shop_id_index');
        });

        Schema::create('user_categories', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('user_id');
            $table->unsignedInteger('category_id');

            $table->index(['category_id'], 'user_categories_category_id_index');
            $table->unique(['user_id', 'category_id'], 'user_categories_d51dd0db_unique');
            $table->index(['user_id'], 'user_categories_user_id_index');
        });

        Schema::create('tags', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->string('reference');
            $table->integer('product_count')->default(0);
            $table->integer('post_count')->default(0);
            $table->integer('article_count')->default(0);
            $table->integer('unregistered_live_product_count')->default(0);
            $table->integer('unregistered_live_post_count')->default(0);
            $table->integer('unregistered_live_article_count')->default(0);
            $table->integer('registered_live_article_count')->default(0);
            $table->integer('registered_live_product_count')->default(0);
            $table->integer('registered_live_post_count')->default(0);
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();

            $table->unique(['reference'], 'tags_b8af13ea_unique');
            $table->index(['reference'], 'tags_reference_index');
            $table->index(['registered_live_article_count'], 'tags_registered_live_article_count_index');
            $table->index(['registered_live_post_count'], 'tags_registered_live_post_count_index');
            $table->index(['registered_live_product_count'], 'tags_registered_live_product_count_index');
            $table->index(['unregistered_live_article_count'], 'tags_unregistered_live_article_count_index');
            $table->index(['unregistered_live_post_count'], 'tags_unregistered_live_post_count_index');
            $table->index(['unregistered_live_product_count'], 'tags_unregistered_live_product_count_index');
        });

        Schema::create('publish_dates', function (Blueprint $table) {
            $table->increments('id');
            $table->date('published_at');
            $table->string('reference');
            $table->integer('product_count')->default(0);
            $table->integer('post_count')->default(0);
            $table->integer('article_count')->default(0);
            $table->integer('unregistered_live_product_count')->default(0);
            $table->integer('unregistered_live_post_count')->default(0);
            $table->integer('unregistered_live_article_count')->default(0);
            $table->integer('registered_live_article_count')->default(0);
            $table->integer('registered_live_product_count')->default(0);
            $table->integer('registered_live_post_count')->default(0);
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();

            $table->unique(['reference'], 'publish_dates_b8af13ea_unique');
            $table->index(['reference'], 'publish_dates_reference_index');
            $table->index(['registered_live_article_count'], 'publish_dates_registered_live_article_count_index');
            $table->index(['registered_live_post_count'], 'publish_dates_registered_live_post_count_index');
            $table->index(['registered_live_product_count'], 'publish_dates_registered_live_product_count_index');
            $table->index(['unregistered_live_article_count'], 'publish_dates_unregistered_live_article_count_index');
            $table->index(['unregistered_live_post_count'], 'publish_dates_unregistered_live_post_count_index');
            $table->index(['unregistered_live_product_count'], 'publish_dates_unregistered_live_product_count_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('publish_dates');
        Schema::dropIfExists('tags');
        Schema::dropIfExists('user_categories');
        Schema::dropIfExists('categories');
        Schema::dropIfExists('media');
        Schema::dropIfExists('files');
        Schema::dropIfExists('image_cache');
        Schema::dropIfExists('images');
        Schema::dropIfExists('urls');
        Schema::dropIfExists('log_views');
        Schema::dropIfExists('log_urls');
        Schema::dropIfExists('log_commands');
        Schema::dropIfExists('log_categories');
        Schema::dropIfExists('log_activity');
        Schema::dropIfExists('log_access');
        Schema::dropIfExists('text');
        Schema::dropIfExists('information');
        Schema::dropIfExists('settings');
        Schema::dropIfExists('permissions');
        Schema::dropIfExists('parameters');
        Schema::dropIfExists('addresses');
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('failed_jobs');
        Schema::dropIfExists('password_resets');
        Schema::dropIfExists('users');
    }
};
