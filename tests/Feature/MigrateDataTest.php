<?php

namespace MrJohnMain\Nina\Tests\Feature;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use MrJohnMain\Nina\Tests\FeatureTestCase;

class MigrateDataTest extends FeatureTestCase
{
    private const MIGRATION = <<<'MIGRATION'
        <?php

        use Illuminate\Database\Migrations\Migration;
        use Illuminate\Support\Facades\DB;

        return new class extends Migration
        {
            public function up()
            {
                DB::table('text')->insert(['name' => 'SOURCE', 'reference' => 'SOURCE', 'content' => '', 'active' => true]);
            }
        };
        MIGRATION;

    protected function tearDown(): void
    {
        File::deleteDirectory(database_path('data'));
        File::deleteDirectory(database_path('migrations/data'));

        parent::tearDown();
    }

    private function addMigration(string $directory, string $name, string $source): void
    {
        File::ensureDirectoryExists(database_path($directory));
        File::put(database_path($directory.'/'.$name.'.php'), str_replace('SOURCE', $source, self::MIGRATION));
    }

    public function test_it_runs_migrations_in_database_data(): void
    {
        $this->addMigration('data', '2030_01_01_000000_in_data', 'data');

        $this->artisan('migrate:data')->assertExitCode(0);

        $this->assertTrue(DB::table('text')->where('reference', 'data')->exists());
    }

    public function test_it_runs_migrations_in_database_migrations_data(): void
    {
        $this->addMigration('migrations/data', '2030_01_01_000001_in_migrations', 'migrations-data');

        $this->artisan('migrate:data')->assertExitCode(0);

        $this->assertTrue(DB::table('text')->where('reference', 'migrations-data')->exists());
    }

    public function test_it_runs_ninas_own(): void
    {
        $this->artisan('migrate:data')->assertExitCode(0);

        $this->assertTrue(DB::table('text')->where('reference', 'auth-login')->exists());
    }

    public function test_status_runs_nothing(): void
    {
        $this->addMigration('data', '2030_01_01_000003_status', 'status');

        $this->artisan('migrate:data', ['--status' => true]);

        $this->assertFalse(DB::table('text')->where('reference', 'status')->exists());
    }

    public function test_a_second_run_changes_nothing(): void
    {
        $this->addMigration('data', '2030_01_01_000002_once', 'once');

        $this->artisan('migrate:data')->assertExitCode(0);
        $this->artisan('migrate:data')->assertExitCode(0);

        $this->assertSame(1, DB::table('text')->where('reference', 'once')->count());
    }

    public function test_a_site_can_replace_one_of_ninas(): void
    {
        $this->addMigration('data', '2020_11_13_090300_default_text', 'replaced');

        $this->artisan('migrate:data')->assertExitCode(0);

        $this->assertFalse(DB::table('text')->where('reference', 'auth-login')->exists());
    }

    public function test_it_refuses_the_well_known_password(): void
    {
        File::ensureDirectoryExists(database_path('data'));
        File::put(database_path('data/2030_01_01_000000_admin.php'), "<?php \\Hash::make('qwerty');");

        $this->artisan('migrate:data')->assertExitCode(1);
    }

    public function test_it_allows_the_well_known_password_once_it_has_run(): void
    {
        File::ensureDirectoryExists(database_path('data'));
        File::put(database_path('data/2030_01_01_000000_admin.php'), "<?php \\Hash::make('qwerty');");
        DB::table('migrations')->insert(['migration' => '2030_01_01_000000_admin', 'batch' => 1]);

        $this->artisan('migrate:data')->assertExitCode(0);
    }
}
