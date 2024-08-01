<?php
namespace MrJohnMain\Nina\Tests\DBImporter;

class Importer
{
    public function __construct(
        protected DatabaseConnection $database_connection
    ) {
    }

    /**
     * Create test database
     */
    public function dropAndCreateTestingDatabase(): void
    {
        $sql_queries = [
            'DROP DATABASE IF EXISTS nina_testing',
            'CREATE DATABASE nina_testing'
        ];

        $this->database_connection->runQuery(implode(';', $sql_queries));
    }

    /**
     * Import existing legacy database structure and with laravel migrations
     */
    public  function importTestingDatabase(): void
    {
        return;

        $sql_queries = [
            'USE nina_testing',
            file_get_contents(base_path('vendor/mrjohnmain/nina/tests/database/nina.sql'))
        ];

        $this->database_connection->runQuery(implode(';', $sql_queries));
    }
}