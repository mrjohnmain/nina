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

        Schema::create('pages', function (Blueprint $table) {
            $table->increments('id');
            $table->string('identifier')->nullable();
            $table->unsignedInteger('user_id')->nullable();
            $table->string('name');
            $table->text('subtitle')->nullable();
            $table->string('reference');
            $table->string('template')->nullable();
            $table->text('abstract')->nullable();
            $table->text('content')->nullable();
            $table->text('content_2')->nullable();
            $table->text('content_3')->nullable();
            $table->text('content_4')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->boolean('registered')->default(false);
            $table->boolean('registered_only')->default(false);
            $table->integer('views')->default(0);
            $table->boolean('active')->default(false);
            $table->integer('sequence')->default(0);
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();

            $table->index(['identifier'], 'pages_identifier_index');
            $table->index(['published_at', 'active'], 'pages_published_at_active_index');
            $table->index(['reference'], 'pages_reference_index');
            $table->index(['sequence', 'active'], 'pages_sequence_active_index');
            $table->index(['user_id'], 'pages_user_id_index');
        });

        Schema::create('page_media', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('page_id')->nullable();
            $table->unsignedInteger('media_id');
            $table->string('identifier')->nullable();
            $table->string('size')->default('full');
            $table->boolean('featured')->default(false);

            $table->index(['identifier'], 'page_media_identifier_index');
            $table->index(['media_id'], 'page_media_media_id_index');
            $table->index(['page_id'], 'page_media_page_id_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('page_media');
        Schema::dropIfExists('pages');
    }
};
