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

        Schema::create('posts', function (Blueprint $table) {
            $table->increments('id');
            $table->string('identifier')->nullable();
            $table->unsignedInteger('user_id')->nullable();
            $table->string('name');
            $table->text('subtitle')->nullable();
            $table->string('reference');
            $table->text('abstract')->nullable();
            $table->text('content')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->boolean('registered')->default(false);
            $table->boolean('registered_only')->default(false);
            $table->boolean('quick')->default(false);
            $table->integer('views')->default(0);
            $table->boolean('active')->default(false);
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();

            $table->index(['identifier'], 'posts_identifier_index');
            $table->index(['published_at', 'active'], 'posts_published_at_active_index');
            $table->index(['reference'], 'posts_reference_index');
            $table->index(['user_id'], 'posts_user_id_index');
        });

        Schema::create('post_categories', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('post_id')->nullable();
            $table->unsignedInteger('category_id')->nullable();

            $table->unique(['post_id', 'category_id'], 'post_categories_5356f02d_unique');
            $table->index(['category_id'], 'post_categories_category_id_index');
            $table->index(['post_id'], 'post_categories_post_id_index');
        });

        Schema::create('post_media', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('post_id')->nullable();
            $table->unsignedInteger('media_id');
            $table->string('identifier')->nullable();
            $table->string('size')->default('full');
            $table->boolean('featured')->default(false);

            $table->index(['identifier'], 'post_media_identifier_index');
            $table->index(['media_id'], 'post_media_media_id_index');
            $table->index(['post_id'], 'post_media_post_id_index');
        });

        Schema::create('post_publish_dates', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('post_id');
            $table->unsignedInteger('publish_date_id');

            $table->index(['post_id'], 'post_publish_dates_post_id_index');
            $table->index(['publish_date_id'], 'post_publish_dates_publish_date_id_index');
        });

        Schema::create('post_tags', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('post_id');
            $table->unsignedInteger('tag_id')->nullable();
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();

            $table->unique(['post_id', 'tag_id'], 'post_tags_de6cdc6a_unique');
            $table->index(['post_id'], 'post_tags_post_id_index');
            $table->index(['tag_id'], 'post_tags_tag_id_index');
        });

        Schema::create('videos', function (Blueprint $table) {
            $table->increments('id');
            $table->string('identifier')->nullable();
            $table->unsignedInteger('user_id')->nullable();
            $table->unsignedInteger('post_id')->nullable();
            $table->string('name');
            $table->string('reference');
            $table->string('thumbnail')->nullable();
            $table->text('content')->nullable();
            $table->boolean('active')->default(false);
            $table->timestamp('published_at')->nullable();
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();

            $table->index(['identifier'], 'videos_identifier_index');
            $table->index(['post_id'], 'videos_post_id_index');
            $table->index(['published_at'], 'videos_published_at_index');
            $table->index(['reference'], 'videos_reference_index');
            $table->index(['user_id'], 'videos_user_id_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('videos');
        Schema::dropIfExists('post_tags');
        Schema::dropIfExists('post_publish_dates');
        Schema::dropIfExists('post_media');
        Schema::dropIfExists('post_categories');
        Schema::dropIfExists('posts');
    }
};
