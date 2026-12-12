<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Pages that were looked at, who by, and how they found them.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('log_visits', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedInteger('user_id')->nullable();
            // The same each time for one account, or for one browser at one address
            $table->char('visitor', 32);
            $table->string('ip', 45)->nullable();
            $table->string('path');
            $table->boolean('found')->default(true);
            // Whether they came from somewhere else, rather than another page of the site
            $table->boolean('entry')->default(false);
            $table->string('source', 20)->nullable();
            $table->string('referrer')->nullable();
            $table->string('referrer_url', 500)->nullable();
            $table->string('search_term')->nullable();
            $table->string('campaign')->nullable();
            $table->string('device', 20)->nullable();
            $table->string('browser', 50)->nullable();
            $table->string('platform', 50)->nullable();
            $table->timestamp('created_at')->nullable();

            $table->index(['created_at', 'found', 'visitor'], 'log_visits_created_at_index');
            $table->index(['user_id'], 'log_visits_user_id_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('log_visits');
    }
};
