<?php

namespace MrJohnMain\Nina\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use MrJohnMain\Nina\Library\Migrations;

/**
 * Moves a site whose database was built from NINA's published migrations onto the
 * baseline migrations that now load from the package.
 */
class AdoptMigrations extends Command
{
    protected $signature = 'nina:adopt-migrations {--dry-run : Report what would happen, changing nothing}';

    protected $description = 'Move an existing database from NINA\'s old migrations to its baseline';

    public function handle(): int
    {
        $root = dirname(__DIR__, 3).'/database/migrations';
        $legacy = $this->names($root.'/legacy');
        $baseline = $this->names($root.'/baseline');
        $copies = array_values(array_filter($legacy, fn ($name) => File::exists(database_path('migrations/'.$name.'.php'))));

        // These copies would run alongside the baseline and fail, whatever state the database is in
        if (! Schema::hasTable('users') || ! Migrations::onOldHistory()) {
            $this->info(Schema::hasTable('users')
                ? 'This database is already on the baseline.'
                : 'This database has no tables yet, so php artisan migrate is all it needs.');

            if ($this->option('dry-run')) {
                collect($copies)->each(fn ($name) => $this->line('  delete database/migrations/'.$name.'.php'));
            } else {
                File::delete(array_map(fn ($name) => database_path('migrations/'.$name.'.php'), $copies));
            }

            return self::SUCCESS;
        }

        $pending = array_values(array_diff($legacy, DB::table('migrations')->pluck('migration')->all()));

        $this->line(count($pending).' old migrations still need to run, and '.count($copies).' published copies will be removed.');

        if ($this->option('dry-run')) {
            collect($pending)->each(fn ($name) => $this->line('  run '.$name));
            collect($copies)->each(fn ($name) => $this->line('  delete database/migrations/'.$name.'.php'));

            return self::SUCCESS;
        }

        // The rest of the process assumes the final schema, so stop here if it is not reached
        if ($pending && $this->call('migrate', ['--path' => $root.'/legacy', '--realpath' => true, '--force' => true]) !== self::SUCCESS) {
            $this->error('The old migrations did not finish, so nothing else was changed.');

            return self::FAILURE;
        }

        DB::transaction(function () use ($legacy, $baseline) {
            $batch = (int) DB::table('migrations')->max('batch') + 1;

            DB::table('migrations')->whereIn('migration', $legacy)->delete();
            $missing = array_diff($baseline, DB::table('migrations')->whereIn('migration', $baseline)->pluck('migration')->all());

            DB::table('migrations')->insert(array_map(fn ($name) => ['migration' => $name, 'batch' => $batch], array_values($missing)));
        });

        File::delete(array_map(fn ($name) => database_path('migrations/'.$name.'.php'), $copies));

        $this->info('This database is now on the baseline.');

        return self::SUCCESS;
    }

    private function names(string $path): array
    {
        return array_map(fn ($file) => basename($file, '.php'), glob($path.'/*.php'));
    }
}
