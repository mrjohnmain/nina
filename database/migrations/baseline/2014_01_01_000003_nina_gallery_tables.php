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

        Schema::create('galleries', function (Blueprint $table) {
            $table->increments('id');
            $table->string('identifier')->nullable();
            $table->string('name');
            $table->string('reference');
            $table->string('display');
            $table->text('content')->nullable();
            $table->boolean('active')->default(false);
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();

            $table->index(['identifier'], 'galleries_identifier_index');
            $table->index(['reference'], 'galleries_reference_index');
        });

        Schema::create('gallery_media', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('gallery_id')->nullable();
            $table->unsignedInteger('media_id');
            $table->string('identifier')->nullable();
            $table->string('size')->default('full');
            $table->boolean('featured')->default(false);

            $table->index(['gallery_id'], 'gallery_media_gallery_id_index');
            $table->index(['identifier'], 'gallery_media_identifier_index');
            $table->index(['media_id'], 'gallery_media_media_id_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gallery_media');
        Schema::dropIfExists('galleries');
    }
};
