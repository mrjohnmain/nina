<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Every table but a pivot has both timestamps, and logs are indexed by when, as they are listed and pruned by it
 */
return new class extends Migration
{
    /** Columns given timestamps they lacked, by table */
    private const TIMESTAMPS = [
        'failed_jobs' => ['created_at', 'updated_at'],
        'password_resets' => ['updated_at'],
    ];

    /** Indexes for columns that are looked up, sorted or pruned by, by table */
    private const INDEXES = [
        'log_access' => [['created_at']],
        'log_activity' => [['created_at']],
        'log_commands' => [['created_at']],
        'log_urls' => [['created_at']],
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
