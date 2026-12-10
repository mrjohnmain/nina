<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class GoogleCalendarFlags extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('calendars', function (Blueprint $table) {
            $table->boolean('google')->after('content')->default(false);
            $table->string('google_api_key')->after('google')->nullable();
            $table->string('google_calendar_id')->after('google_api_key')->nullable();
            $table->boolean('google_show_title')->after('google_calendar_id')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('calendars', function (Blueprint $table) {
            $table->dropColumn('google');
            $table->dropColumn('google_api_key');
            $table->dropColumn('google_calendar_id');
            $table->dropColumn('google_show_title');
        });
    }
}
