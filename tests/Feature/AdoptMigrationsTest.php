<?php

namespace MrJohnMain\Nina\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabaseState;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use MrJohnMain\Nina\Tests\FeatureTestCase;

class AdoptMigrationsTest extends FeatureTestCase
{
    private const LEGACY = __DIR__.'/../../database/migrations/legacy';

    protected function connectionsToTransact(): array
    {
        return [];
    }

    protected function setUp(): void
    {
        RefreshDatabaseState::$migrated = false;

        parent::setUp();

        if (config('database.default') !== 'mysql') {
            $this->markTestSkipped('The old migrations only ever had to run on MySQL');
        }

        Artisan::call('db:wipe', ['--force' => true]);
    }

    protected function tearDown(): void
    {
        RefreshDatabaseState::$migrated = false;
        File::delete(database_path('migrations/2020_10_13_080200_link_table.php'));

        parent::tearDown();
    }

    private function buildLegacyDatabase(): void
    {
        $this->artisan('migrate', ['--path' => realpath(self::LEGACY), '--realpath' => true, '--force' => true])->assertExitCode(0);
    }

    public function test_a_database_with_no_tables_is_left_for_migrate(): void
    {
        $this->artisan('nina:adopt-migrations')->assertExitCode(0);

        $this->assertFalse(Schema::hasTable('users'));
    }

    public function test_published_copies_are_removed_from_an_empty_database(): void
    {
        File::put(database_path('migrations/2020_10_13_080200_link_table.php'), '<?php');

        $this->artisan('nina:adopt-migrations')->assertExitCode(0);

        $this->assertFileDoesNotExist(database_path('migrations/2020_10_13_080200_link_table.php'));
    }

    public function test_published_copies_are_removed_from_a_database_on_the_baseline(): void
    {
        $this->artisan('migrate', ['--force' => true])->assertExitCode(0);
        File::put(database_path('migrations/2020_10_13_080200_link_table.php'), '<?php');

        $this->artisan('nina:adopt-migrations')->assertExitCode(0);

        $this->assertFileDoesNotExist(database_path('migrations/2020_10_13_080200_link_table.php'));
    }

    public function test_a_database_on_the_old_history_moves_to_the_baseline(): void
    {
        $this->buildLegacyDatabase();

        $this->artisan('nina:adopt-migrations')->assertExitCode(0);

        $this->assertTrue(DB::table('migrations')->where('migration', '2014_01_01_000000_nina_core_tables')->exists());
    }

    public function test_the_old_history_is_forgotten(): void
    {
        $this->buildLegacyDatabase();

        $this->artisan('nina:adopt-migrations')->assertExitCode(0);

        $this->assertFalse(DB::table('migrations')->where('migration', '2020_10_13_080200_link_table')->exists());
    }

    public function test_nothing_is_left_to_migrate_afterwards(): void
    {
        $this->buildLegacyDatabase();
        $this->artisan('nina:adopt-migrations')->assertExitCode(0);

        $this->artisan('migrate', ['--force' => true])->assertExitCode(0);

        $this->assertSame(0, DB::table('migrations')->where('migration', 'like', '2020_%')->count());
    }

    /** Composer runs migrate after updating, before anyone has had the chance to adopt. */
    public function test_migrating_before_adopting_changes_nothing(): void
    {
        $this->buildLegacyDatabase();

        $this->artisan('migrate', ['--force' => true])->assertExitCode(0);

        $this->assertTrue(DB::table('migrations')->where('migration', '2020_10_13_080200_link_table')->exists());
    }

    public function test_adopting_after_migrating_still_works(): void
    {
        $this->buildLegacyDatabase();
        $this->artisan('migrate', ['--force' => true])->assertExitCode(0);

        $this->artisan('nina:adopt-migrations')->assertExitCode(0);

        $this->assertFalse(DB::table('migrations')->where('migration', '2020_10_13_080200_link_table')->exists());
    }

    public function test_migrations_a_site_never_ran_are_run_first(): void
    {
        $this->buildLegacyDatabase();
        DB::table('migrations')->where('migration', '2023_05_18_162955_image_cache_table')->delete();
        Schema::drop('image_cache');

        $this->artisan('nina:adopt-migrations')->assertExitCode(0);

        $this->assertTrue(Schema::hasTable('image_cache'));
    }

    public function test_published_copies_are_removed(): void
    {
        $this->buildLegacyDatabase();
        File::ensureDirectoryExists(database_path('migrations'));
        File::put(database_path('migrations/2020_10_13_080200_link_table.php'), '<?php');

        $this->artisan('nina:adopt-migrations')->assertExitCode(0);

        $this->assertFileDoesNotExist(database_path('migrations/2020_10_13_080200_link_table.php'));
    }

    public function test_a_sites_own_migrations_are_kept(): void
    {
        $this->buildLegacyDatabase();
        DB::table('migrations')->insert(['migration' => '2025_01_01_000000_site_table', 'batch' => 1]);

        $this->artisan('nina:adopt-migrations')->assertExitCode(0);

        $this->assertTrue(DB::table('migrations')->where('migration', '2025_01_01_000000_site_table')->exists());
    }

    public function test_a_dry_run_changes_nothing(): void
    {
        $this->buildLegacyDatabase();

        $this->artisan('nina:adopt-migrations', ['--dry-run' => true])->assertExitCode(0);

        $this->assertFalse(DB::table('migrations')->where('migration', '2014_01_01_000000_nina_core_tables')->exists());
    }

    public function test_running_it_twice_is_harmless(): void
    {
        $this->buildLegacyDatabase();
        $this->artisan('nina:adopt-migrations')->assertExitCode(0);

        $this->artisan('nina:adopt-migrations')->assertExitCode(0);

        $this->assertSame(1, DB::table('migrations')->where('migration', '2014_01_01_000000_nina_core_tables')->count());
    }
}
