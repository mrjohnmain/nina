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

        Schema::create('help', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('user_id');
            $table->unsignedInteger('responder_id')->nullable();
            $table->string('name');
            $table->text('content');
            $table->string('filename')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();

            $table->index(['responder_id'], 'help_responder_id_index');
            $table->index(['user_id'], 'help_user_id_index');
        });

        Schema::create('help_comments', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('help_id');
            $table->unsignedInteger('user_id');
            $table->text('content');
            $table->string('filename')->nullable();
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();

            $table->index(['help_id'], 'help_comments_help_id_index');
            $table->index(['user_id'], 'help_comments_user_id_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('help_comments');
        Schema::dropIfExists('help');
    }
};
