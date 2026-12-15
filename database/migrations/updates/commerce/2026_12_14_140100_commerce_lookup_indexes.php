<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Orders by when they were charged and made, payments by when they were made, vouchers by code and order items by
 * their combination
 */
return new class extends Migration
{
    /** Columns given timestamps they lacked, by table */
    private const TIMESTAMPS = [];

    /** Indexes for columns that are looked up, sorted or pruned by, by table */
    private const INDEXES = [
        'orders' => [['charged_at'], ['created_at']],
        'payments' => [['created_at']],
        'vouchers' => [['reference']],
        // Also made with the column since, so only sites that added it earlier need this
        'order_items' => [['product_combination_id']],
    ];

    public function up(): void
    {
        foreach (self::TIMESTAMPS as $table => $columns) {
            foreach ($columns as $column) {
                if (Schema::hasTable($table) && ! Schema::hasColumn($table, $column)) {
                    Schema::table($table, fn (Blueprint $blueprint) => $blueprint->timestamp($column)->nullable());
                }
            }
        }

        foreach (self::INDEXES as $table => $indexes) {
            foreach ($indexes as $columns) {
                if (Schema::hasTable($table) && ! Schema::hasIndex($table, $columns)) {
                    Schema::table($table, fn (Blueprint $blueprint) => $blueprint->index($columns));
                }
            }
        }
    }

    public function down(): void
    {
        foreach (self::INDEXES as $table => $indexes) {
            foreach ($indexes as $columns) {
                if (Schema::hasTable($table) && Schema::hasIndex($table, $columns)) {
                    Schema::table($table, fn (Blueprint $blueprint) => $blueprint->dropIndex($columns));
                }
            }
        }

        foreach (self::TIMESTAMPS as $table => $columns) {
            if (Schema::hasTable($table)) {
                Schema::table($table, fn (Blueprint $blueprint) => $blueprint->dropColumn($columns));
            }
        }
    }
};
