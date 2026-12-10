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

        Schema::create('registration_tokens', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('user_id')->nullable();
            $table->unsignedInteger('sender_id')->nullable();
            $table->string('reference');
            $table->string('email');
            $table->integer('level')->default(0);
            $table->boolean('all_categories')->default(false);
            $table->timestamp('sent_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamp('used_at')->nullable();
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();

            $table->unique(['reference'], 'registration_tokens_b8af13ea_unique');
            $table->index(['email', 'used_at'], 'registration_tokens_email_used_at_index');
            $table->index(['sender_id'], 'registration_tokens_sender_id_index');
            $table->index(['user_id'], 'registration_tokens_user_id_index');
        });

        Schema::create('registration_token_categories', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('registration_token_id');
            $table->unsignedInteger('category_id');

            $table->unique(['registration_token_id', 'category_id'], 'registration_token_categories_4d0809b5_unique');
            $table->index(['category_id'], 'registration_token_categories_category_id_index');
            $table->index(['registration_token_id'], 'registration_token_categories_registration_token_id_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registration_token_categories');
        Schema::dropIfExists('registration_tokens');
    }
};
