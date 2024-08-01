<?php
namespace MrJohnMain\Nina\Tests\Concerns;

use Illuminate\Contracts\Console\Kernel as ConsoleCommand;

use MrJohnMain\Nina\Tests\DBImporter\DatabaseConnection;

trait HasTestDatabase
{
    protected static bool $db_imported = false;
    protected static bool $db_migrated = false;

    public function __construct($name)
    {
        parent::__construct($name);

        $connection = new DatabaseConnection();

        $connection->runQuery('CREATE DATABASE IF NOT EXISTS nina_testing');
    }

    /**
     * Setup test suite to import existing database structure and run latest migrations
     */
    protected function setUp(): void
    {
        parent::setUp();

        /**
         * Migrate test database and set migrated status, so it is only run once for all tests
         */
        if (! static::$db_migrated) {
            $this->app[ConsoleCommand::class]->call('migrate');

            static::$db_migrated = true;
        }
    }
}