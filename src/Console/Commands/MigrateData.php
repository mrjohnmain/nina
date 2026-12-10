<?php

namespace MrJohnMain\Nina\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;

/**
 * Runs data migrations, which add rows rather than change the schema, so stay apart from
 * php artisan migrate. They are recorded in the migrations table, so each runs only once.
 */
class MigrateData extends Command
{
    /** Old installs created an administrator with this password. */
    private const WELL_KNOWN_PASSWORD = '/Hash::make\(\s*[\'"]qwerty[\'"]/';

    protected $signature = 'migrate:data
        {--database= : The database connection to use}
        {--force : Run when in production}
        {--pretend : Show the SQL that would run}
        {--step : Allow each one to be rolled back individually}
        {--status : List those that have not run, and run nothing}';

    protected $description = 'Run the data migrations in database/data and database/migrations/data, and Nina\'s own';

    public function handle(): int
    {
        // Later paths win a clash of file name, so a site can replace one of Nina's
        $paths = array_values(array_filter([
            dirname(__DIR__, 3).'/database/migrations/data',
            database_path('data'),
            database_path('migrations/data'),
        ], 'is_dir'));

        if ($this->option('status')) {
            return $this->call('migrate:status', ['--path' => $paths, '--realpath' => true, '--pending' => true]);
        }

        $unsafe = $this->unsafeMigrations($paths);

        if ($unsafe) {
            $this->error('These create an account with a well-known password. Delete them, and use php artisan nina:install to create an administrator:');
            collect($unsafe)->each(fn ($file) => $this->line('  '.$file));

            return self::FAILURE;
        }

        return $this->call('migrate', array_filter([
            '--path' => $paths,
            '--realpath' => true,
            '--database' => $this->option('database'),
            '--force' => $this->option('force'),
            '--pretend' => $this->option('pretend'),
            '--step' => $this->option('step'),
        ]));
    }

    private function unsafeMigrations(array $paths): array
    {
        $ran = Schema::hasTable('migrations') ? DB::table('migrations')->pluck('migration')->all() : [];

        return collect($paths)
            ->flatMap(fn ($path) => File::glob($path.'/*.php'))
            ->reject(fn ($file) => in_array(basename($file, '.php'), $ran))
            ->filter(fn ($file) => preg_match(self::WELL_KNOWN_PASSWORD, File::get($file)))
            ->values()
            ->all();
    }
}
