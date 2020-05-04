<?php

namespace MrJohnMain\Nina\Providers;

use MrJohnMain\Nina\Database\Console\Migrations\MigrateDataCommand;
use Illuminate\Database\Migrations\DatabaseMigrationRepository;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class DataMigrationServiceProvider extends \Illuminate\Database\MigrationServiceProvider
{
    /**
     * The commands to be registered.
     *
     * @var array
     */
    protected $commands = [
        'Data' => 'command.migrate.data'
    ];

    public function register()
    {
        $this->registerCommands($this->commands);

        return parent::register();
    }

    /**
     * Register the "migrate" migration command.
     *
     * @return void
     */
    protected function registerDataCommand()
    {
        $this->app->singleton('command.migrate.data', function ($app) {
            return new MigrateDataCommand($app['migrator']);
        });
    }
}