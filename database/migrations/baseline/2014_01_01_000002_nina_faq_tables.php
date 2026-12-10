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

        Schema::create('faqs', function (Blueprint $table) {
            $table->increments('id');
            $table->string('identifier')->nullable();
            $table->string('name');
            $table->text('content')->nullable();
            $table->integer('sequence');
            $table->boolean('active')->default(false);
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();

            $table->index(['identifier'], 'faqs_identifier_index');
        });

        Schema::create('faq_media', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('faq_id')->nullable();
            $table->unsignedInteger('media_id');
            $table->string('identifier')->nullable();
            $table->string('size')->default('full');
            $table->boolean('featured')->default(false);

            $table->index(['faq_id'], 'faq_media_faq_id_index');
            $table->index(['identifier'], 'faq_media_identifier_index');
            $table->index(['media_id'], 'faq_media_media_id_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('faq_media');
        Schema::dropIfExists('faqs');
    }
};
