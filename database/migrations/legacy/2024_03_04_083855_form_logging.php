<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class FormLogging extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('form_responses', function ($table) {
            $table->string('blacklist_match')->nullable()->after('blacklist');
            $table->timestamp('released_at')->nullable()->after('blacklist_match');
            $table->timestamp('sent_at')->nullable()->after('released_at');
            $table->timestamp('resent_at')->nullable()->after('sent_at');
        });

        Schema::create('form_response_recipients', function ($table) {
            $table->increments('id');
            $table->unsignedInteger('form_response_id')->index();
            $table->unsignedInteger('user_id')->index();
        });

        Schema::table('posts', function ($table) {
            $table->boolean('quick')->default(false)->after('registered_only');
        });

        Schema::create('commits', function ($table) {
            $table->increments('id');
            $table->string('version')->nullable()->index();
            $table->string('message')->nullable()->index();
            $table->boolean('tag')->default(false);
            $table->boolean('success')->default(false);
            $table->longtext('log')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('releases', function ($table) {
            $table->increments('id');
            $table->string('version')->nullable()->index();
            $table->boolean('tag')->default(false);
            $table->boolean('success')->default(false);
            $table->longtext('log')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('log_commands', function ($table) {
            $table->increments('id');
            $table->unsignedInteger('user_id')->nullable()->index();
            $table->string('command')->nullable();
            $table->string('status_code')->nullable();
            $table->longtext('response')->nullable();
            $table->boolean('success')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('form_responses', function (Blueprint $table) {
            $table->dropColumn('blacklist_match');
            $table->dropColumn('released_at');
            $table->dropColumn('resent_at');
        });

        Schema::table('posts', function (Blueprint $table) {
            $table->dropColumn('quick');
        });

        Schema::dropIfExists('deployments');
        Schema::dropIfExists('commits');
        Schema::dropIfExists('releases');
        Schema::dropIfExists('form_response_recipients');
        Schema::dropIfExists('log_commands');
    }
}
