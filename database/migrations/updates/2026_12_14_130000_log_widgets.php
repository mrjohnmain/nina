<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Each time a widget is shown or used, without anything about who used it
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('log_widgets', function (Blueprint $table) {
            $table->increments('id');
            $table->string('widget');
            $table->string('action');
            $table->string('reference')->nullable();
            $table->string('path')->nullable();
            $table->timestamps();

            $table->index(['widget', 'created_at']);
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('log_widgets');
    }
};
