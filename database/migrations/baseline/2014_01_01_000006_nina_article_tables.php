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

        Schema::create('articles', function (Blueprint $table) {
            $table->increments('id');
            $table->string('identifier')->nullable();
            $table->unsignedInteger('user_id')->nullable();
            $table->string('name');
            $table->text('subtitle')->nullable();
            $table->string('reference');
            $table->text('abstract')->nullable();
            $table->text('content')->nullable();
            $table->boolean('registered')->default(false);
            $table->boolean('registered_only')->default(false);
            $table->integer('views')->default(0);
            $table->boolean('active')->default(false);
            $table->timestamp('published_at')->nullable();
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();

            $table->index(['identifier'], 'articles_identifier_index');
            $table->index(['name', 'active'], 'articles_name_active_index');
            $table->index(['name', 'registered', 'active'], 'articles_name_registered_active_index');
            $table->index(['published_at', 'active'], 'articles_published_at_active_index');
            $table->index(['published_at', 'registered', 'active'], 'articles_published_at_registered_active_index');
            $table->index(['reference'], 'articles_reference_index');
            $table->index(['user_id'], 'articles_user_id_index');
        });

        Schema::create('article_categories', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('article_id')->nullable();
            $table->unsignedInteger('category_id')->nullable();

            $table->index(['article_id'], 'article_categories_article_id_index');
            $table->index(['category_id'], 'article_categories_category_id_index');
            $table->unique(['article_id', 'category_id'], 'article_categories_f712108a_unique');
        });

        Schema::create('article_media', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('article_id')->nullable();
            $table->unsignedInteger('media_id');
            $table->string('identifier')->nullable();
            $table->string('size')->default('full');
            $table->boolean('featured')->default(false);

            $table->index(['article_id'], 'article_media_article_id_index');
            $table->index(['identifier'], 'article_media_identifier_index');
            $table->index(['media_id'], 'article_media_media_id_index');
        });

        Schema::create('article_publish_dates', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('article_id');
            $table->unsignedInteger('publish_date_id');

            $table->index(['article_id'], 'article_publish_dates_article_id_index');
            $table->index(['publish_date_id'], 'article_publish_dates_publish_date_id_index');
        });

        Schema::create('article_tags', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('article_id');
            $table->unsignedInteger('tag_id')->nullable();
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();

            $table->index(['article_id'], 'article_tags_article_id_index');
            $table->unique(['article_id', 'tag_id'], 'article_tags_c00cf619_unique');
            $table->index(['tag_id'], 'article_tags_tag_id_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('article_tags');
        Schema::dropIfExists('article_publish_dates');
        Schema::dropIfExists('article_media');
        Schema::dropIfExists('article_categories');
        Schema::dropIfExists('articles');
    }
};
