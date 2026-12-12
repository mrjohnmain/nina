<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Costs were whole numbers, so MySQL rounded anything with pence. Existing costs keep their meaning.
 */
return new class extends Migration
{
    private const TABLES = ['products', 'product_attributes', 'product_options'];

    public function up(): void
    {
        foreach (self::TABLES as $name) {
            Schema::table($name, fn (Blueprint $table) => $table->decimal('cost', 10, 2)->default(0)->change());
        }
    }

    /**
     * Going back would lose the pence, so the costs stay as they are.
     */
    public function down(): void
    {
    }
};
