<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Lets a product count stock for each combination of its options, such as large and red.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', fn (Blueprint $table) => $table->boolean('combination_stock')->default(false));

        Schema::create('product_combinations', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('product_id');
            // Its options' IDs in order, such as 4-9
            $table->string('options');
            $table->integer('quantity')->default(0);
            $table->timestamps();

            $table->unique(['product_id', 'options']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_combinations');
        Schema::table('products', fn (Blueprint $table) => $table->dropColumn('combination_stock'));
    }
};
