<?php

namespace MrJohnMain\Nina\Tests\Feature;

use Illuminate\Support\Facades\Schema;
use MrJohnMain\Nina\Tests\FeatureTestCase;

class MigrationsTest extends FeatureTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        if (config('database.default') !== 'mysql') {
            $this->markTestSkipped('SQLite cannot drop indexed columns, so rollbacks are only checked on MySQL');
        }
    }

    public function test_every_migration_can_be_rolled_back(): void
    {
        $this->assertSame(0, $this->artisan('migrate:rollback', ['--step' => 1000])->run());
    }

    public function test_rolling_back_leaves_no_tables_behind(): void
    {
        $this->artisan('migrate:rollback', ['--step' => 1000])->run();

        $tables = collect(Schema::getTables())->pluck('name')->reject(fn ($table) => in_array($table, ['migrations', 'sqlite_sequence']))->values()->all();

        $this->assertSame([], $tables);
    }

    public function test_migrations_can_run_again_after_rolling_back(): void
    {
        $this->artisan('migrate:rollback', ['--step' => 1000])->run();

        $this->assertSame(0, $this->artisan('migrate')->run());
    }
}
