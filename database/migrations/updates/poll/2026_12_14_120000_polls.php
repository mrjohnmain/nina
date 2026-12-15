<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * One-question polls for Widget::poll(), with one vote for each browser
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('polls', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('user_id')->nullable();
            $table->string('name');
            $table->string('reference')->index();
            $table->string('question');
            $table->boolean('show_results')->default(true);
            $table->timestamp('closes_at')->nullable();
            $table->boolean('active')->default(false);
            $table->timestamps();
            $table->softDeletes();

            $table->index('user_id');
            $table->index('created_at');
        });

        Schema::create('poll_options', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('poll_id')->index();
            $table->string('name');
            $table->unsignedInteger('sequence')->default(0);
            $table->timestamps();
        });

        Schema::create('poll_votes', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('poll_id');
            $table->unsignedInteger('poll_option_id')->index();
            // A keyed hash of the browser's voter cookie, so that each browser votes once and nothing identifies it
            $table->string('voter');
            $table->timestamps();

            $table->unique(['poll_id', 'voter']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('poll_votes');
        Schema::dropIfExists('poll_options');
        Schema::dropIfExists('polls');
    }
};
