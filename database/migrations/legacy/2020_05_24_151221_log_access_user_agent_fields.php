<?php

use Illuminate\Database\Migrations\Migration;

class LogAccessUserAgentFields extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('log_access', function ($table) {
            $table->string('device')->nullable()->after('ip');
            $table->string('platform')->nullable()->after('device');
            $table->string('platform_version')->nullable()->after('platform');
            $table->string('browser')->nullable()->after('platform');
            $table->string('browser_version')->nullable()->after('browser');
        });

        Schema::create('log_activity', function ($table) {
            $table->increments('id');
            $table->integer('user_id')->unsigned()->index()->nullable();
            $table->string('path');
            $table->string('ip');
            $table->string('device')->nullable();
            $table->string('platform')->nullable();
            $table->string('platform_version')->nullable();
            $table->string('browser')->nullable();
            $table->string('browser_version')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::table('log_access', function ($table) {
            $table->dropColumn('device');
            $table->dropColumn('platform');
            $table->dropColumn('browser');
            $table->dropColumn('platform_version');
            $table->dropColumn('browser_version');
        });

        Schema::drop('log_activity');
    }
}
