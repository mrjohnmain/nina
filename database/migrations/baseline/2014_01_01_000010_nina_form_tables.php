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

        Schema::create('forms', function (Blueprint $table) {
            $table->increments('id');
            $table->string('identifier')->nullable();
            $table->unsignedInteger('user_id');
            $table->string('name');
            $table->string('reference');
            $table->text('content')->nullable();
            $table->boolean('captcha')->default(false);
            $table->boolean('active')->default(false);
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();

            $table->index(['identifier'], 'forms_identifier_index');
            $table->index(['reference'], 'forms_reference_index');
            $table->index(['user_id'], 'forms_user_id_index');
        });

        Schema::create('form_fields', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('form_id');
            $table->string('name');
            $table->string('reference');
            $table->string('placeholder');
            $table->string('type')->default('text');
            $table->text('content')->nullable();
            $table->boolean('required')->default(false);
            $table->boolean('numeric')->default(false);
            $table->boolean('email')->default(false);
            $table->boolean('active')->default(false);
            $table->integer('sequence')->default(0);
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();

            $table->index(['form_id'], 'form_fields_form_id_index');
            $table->index(['reference'], 'form_fields_reference_index');
        });

        Schema::create('form_media', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('form_id')->nullable();
            $table->unsignedInteger('media_id');
            $table->string('identifier')->nullable();
            $table->string('size')->default('full');
            $table->boolean('featured')->default(false);

            $table->index(['form_id'], 'form_media_form_id_index');
            $table->index(['identifier'], 'form_media_identifier_index');
            $table->index(['media_id'], 'form_media_media_id_index');
        });

        Schema::create('form_blacklists', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('form_id')->nullable();
            $table->string('pattern');
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();

            $table->index(['form_id'], 'form_blacklists_form_id_index');
        });

        Schema::create('form_responses', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('form_id');
            $table->string('ip');
            $table->boolean('blacklist')->default(false);
            $table->string('blacklist_match')->nullable();
            $table->timestamp('released_at')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->timestamp('resent_at')->nullable();
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();

            $table->index(['form_id'], 'responses_form_id_index');
            $table->index(['id', 'form_id', 'blacklist'], 'responses_id_form_id_blacklist_index');
            $table->index(['ip'], 'responses_ip_index');
        });

        Schema::create('form_response_values', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('form_field_id');
            $table->unsignedInteger('form_response_id');
            $table->text('value');
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();

            $table->index(['form_field_id'], 'response_values_form_field_id_index');
            $table->index(['form_response_id'], 'response_values_response_id_index');
        });

        Schema::create('form_response_recipients', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('form_response_id');
            $table->unsignedInteger('user_id');

            $table->index(['form_response_id'], 'form_response_recipients_form_response_id_index');
            $table->index(['user_id'], 'form_response_recipients_user_id_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('form_response_recipients');
        Schema::dropIfExists('form_response_values');
        Schema::dropIfExists('form_responses');
        Schema::dropIfExists('form_blacklists');
        Schema::dropIfExists('form_media');
        Schema::dropIfExists('form_fields');
        Schema::dropIfExists('forms');
    }
};
