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

        Schema::create('calendars', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('user_id')->nullable();
            $table->string('name');
            $table->string('reference');
            $table->text('content')->nullable();
            $table->boolean('google')->default(false);
            $table->string('google_api_key')->nullable();
            $table->string('google_calendar_id')->nullable();
            $table->boolean('google_show_title')->default(false);
            $table->boolean('active')->default(false);
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();

            $table->index(['name', 'active'], 'calendars_name_active_index');
            $table->index(['reference'], 'calendars_reference_index');
            $table->index(['user_id'], 'calendars_user_id_index');
        });

        Schema::create('appointments', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('calendar_id')->nullable();
            $table->string('name');
            $table->text('content')->nullable();
            $table->timestamp('start_at')->nullable();
            $table->timestamp('end_at')->nullable();
            $table->boolean('recur_weekly')->default(false);
            $table->boolean('recur_monthly')->default(false);
            $table->boolean('active')->default(false);
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();

            $table->index(['calendar_id'], 'appointments_calendar_id_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointments');
        Schema::dropIfExists('calendars');
    }
};
