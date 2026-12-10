<?php

namespace MrJohnMain\Nina\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabaseState;
use Illuminate\Support\Facades\Schema;
use MrJohnMain\Nina\Tests\FeatureTestCase;

class MigrationsTest extends FeatureTestCase
{
    /**
     * Schema changes commit on MySQL, so a test transaction cannot undo these tests,
     * and each one rebuilds the database for itself and for whichever test follows.
     */
    protected function connectionsToTransact(): array
    {
        return [];
    }

    protected function tearDown(): void
    {
        RefreshDatabaseState::$migrated = false;

        parent::tearDown();
    }

    protected function setUp(): void
    {
        RefreshDatabaseState::$migrated = false;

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

        $tables = collect(Schema::getTables(\Illuminate\Support\Facades\DB::getDatabaseName()))->pluck('name')->reject(fn ($table) => in_array($table, ['migrations', 'sqlite_sequence']))->values()->all();

        $this->assertSame([], $tables);
    }

    public function test_migrations_can_run_again_after_rolling_back(): void
    {
        $this->artisan('migrate:rollback', ['--step' => 1000])->run();

        $this->assertSame(0, $this->artisan('migrate')->run());
    }
}
