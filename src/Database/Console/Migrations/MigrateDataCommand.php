<?php
namespace MrJohnMain\Nina\Database\Console\Migrations;

class MigrateDataCommand extends \Illuminate\Database\Console\Migrations\MigrateCommand 
{
    /**
     * The console command name.
     *
     * @var string
     */
    protected $name = 'migrate:data';

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'migrate:data {--database= : The database connection to use.}
                {--force : Force the operation to run when in production.}
                {--path= : The path of migrations files to be executed.}
                {--pretend : Dump the SQL queries that would be run.}
                {--seed : Indicates if the seed task should be re-run.}
                {--step : Force the migrations to be run so they can be rolled back individually.}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Run the data migrations';

    /**
     * Get the path to the migration directory.
     *
     * @return string
     */
    protected function getMigrationPath()
    {
        return parent::getMigrationPath() . '/data';
    }
}
