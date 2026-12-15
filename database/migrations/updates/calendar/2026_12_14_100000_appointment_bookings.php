<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Appointments can take bookings, through Widget::booking() and on their own page
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->boolean('bookable')->default(false)->after('recur_monthly');
            $table->unsignedInteger('capacity')->nullable()->after('bookable');
        });

        Schema::create('appointment_bookings', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('appointment_id');
            // Which time it is for, as a repeating appointment happens many times
            $table->timestamp('occurs_at');
            $table->string('name');
            $table->string('email');
            $table->unsignedSmallInteger('places')->default(1);
            $table->timestamps();

            $table->index(['appointment_id', 'occurs_at']);
            $table->unique(['appointment_id', 'occurs_at', 'email']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointment_bookings');

        Schema::table('appointments', function (Blueprint $table) {
            $table->dropColumn(['bookable', 'capacity']);
        });
    }
};
