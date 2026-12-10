<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Each value is looked up constantly, but none had an index. */
    private const LOOKUPS = [
        'galleries' => ['reference', 'identifier'],
        'media' => ['reference', 'identifier'],
        'registration_tokens' => ['reference'],
        'calendars' => ['reference'],
    ];

    /** Rows that can safely lose duplicates, keeping the newest. */
    private const UNIQUE = [
        'parameters' => ['parent_type', 'parent_id', 'key'],
        'product_categories' => ['product_id', 'category_id'],
        'post_categories' => ['post_id', 'category_id'],
        'article_categories' => ['article_id', 'category_id'],
        'user_categories' => ['user_id', 'category_id'],
        'registration_token_categories' => ['registration_token_id', 'category_id'],
        'product_tags' => ['product_id', 'tag_id'],
        'post_tags' => ['post_id', 'tag_id'],
        'article_tags' => ['article_id', 'tag_id'],
        'product_related' => ['product_one_id', 'product_two_id'],
    ];

    /** Other rows point at these, so duplicates need a person to decide. */
    private const UNIQUE_UNLESS_DUPLICATED = [
        'settings' => ['key'],
        'tags' => ['reference'],
        'publish_dates' => ['reference'],
        'registration_tokens' => ['reference'],
    ];

    /** Counters are only ever read by row, so these only slowed every save. */
    private const UNUSED = [
        'categories' => [
            'unregistered_live_product_count', 'unregistered_live_post_count', 'unregistered_live_article_count',
            'registered_live_product_count', 'registered_live_post_count', 'registered_live_article_count',
        ],
    ];

    public function up(): void
    {
        foreach (self::UNIQUE as $table => $columns) {
            if ($this->usable($table, $columns)) {
                $this->removeDuplicates($table, $columns);
                $this->addIndex($table, $columns, true);
            }
        }

        foreach (self::UNIQUE_UNLESS_DUPLICATED as $table => $columns) {
            if ($this->usable($table, $columns) && ! $this->hasDuplicates($table, $columns)) {
                $this->addIndex($table, $columns, true);
            }
        }

        foreach (self::LOOKUPS as $table => $columns) {
            foreach ($columns as $column) {
                if ($this->usable($table, [$column]) && ! Schema::hasIndex($table, [$column])) {
                    $this->addIndex($table, [$column], false);
                }
            }
        }

        foreach (self::UNUSED as $table => $columns) {
            foreach ($columns as $column) {
                if (Schema::hasIndex($table, [$column])) {
                    Schema::table($table, fn (Blueprint $blueprint) => $blueprint->dropIndex([$column]));
                }
            }
        }
    }

    public function down(): void
    {
        foreach (self::UNUSED as $table => $columns) {
            foreach ($columns as $column) {
                if ($this->usable($table, [$column]) && ! Schema::hasIndex($table, [$column])) {
                    $this->addIndex($table, [$column], false);
                }
            }
        }

        foreach (self::LOOKUPS as $table => $columns) {
            foreach ($columns as $column) {
                if (Schema::hasTable($table) && Schema::hasIndex($table, [$column], 'index') && ! isset(self::UNIQUE_UNLESS_DUPLICATED[$table])) {
                    Schema::table($table, fn (Blueprint $blueprint) => $blueprint->dropIndex([$column]));
                }
            }
        }

        foreach (array_merge(self::UNIQUE, self::UNIQUE_UNLESS_DUPLICATED) as $table => $columns) {
            if (Schema::hasTable($table) && Schema::hasIndex($table, $columns, 'unique')) {
                Schema::table($table, fn (Blueprint $blueprint) => $blueprint->dropUnique($this->uniqueName($table, $columns)));
            }
        }
    }

    /** The default name for the longest of these is over MySQL's limit of 64 characters. */
    private function uniqueName(string $table, array $columns): string
    {
        return $table.'_'.substr(md5(implode('_', $columns)), 0, 8).'_unique';
    }

    private function usable(string $table, array $columns): bool
    {
        return Schema::hasTable($table) && Schema::hasColumns($table, $columns);
    }

    private function addIndex(string $table, array $columns, bool $unique): void
    {
        if (Schema::hasIndex($table, $columns, $unique ? 'unique' : 'index')) {
            return;
        }

        Schema::table($table, function (Blueprint $blueprint) use ($table, $columns, $unique) {
            $unique ? $blueprint->unique($columns, $this->uniqueName($table, $columns)) : $blueprint->index($columns);
        });
    }

    private function hasDuplicates(string $table, array $columns): bool
    {
        return DB::table($table)->select($columns)->groupBy($columns)->havingRaw('COUNT(*) > 1')->exists();
    }

    private function removeDuplicates(string $table, array $columns): void
    {
        $key = Schema::hasColumn($table, 'id') ? 'id' : null;
        $duplicates = DB::table($table)->select($columns)->groupBy($columns)->havingRaw('COUNT(*) > 1')->get();

        foreach ($duplicates as $duplicate) {
            $matching = DB::table($table)->where((array) $duplicate);

            if ($key) {
                (clone $matching)->where($key, '<', (clone $matching)->max($key))->delete();
            } else {
                $row = (array) (clone $matching)->first();
                $matching->delete();
                DB::table($table)->insert($row);
            }
        }
    }
};
