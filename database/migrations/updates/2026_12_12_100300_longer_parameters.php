<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * A textarea in nina.json can hold more than the 255 characters there was room for.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('parameters', fn (Blueprint $table) => $table->text('value')->nullable()->change());
    }

    /**
     * Going back could cut values short, so they stay as they are.
     */
    public function down(): void
    {
    }
};
