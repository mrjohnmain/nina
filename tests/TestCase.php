<?php

namespace MrJohnMain\Nina\Tests;

use Orchestra\Testbench\TestCase as Orchestra;

/**
 * Package-level test case. Nina is tested inside Orchestra Testbench rather
 * than requiring a consuming Laravel application to be present.
 */
abstract class TestCase extends Orchestra
{
    /** Keep the package test bootstrap independent of Nina's host-facing providers. */
    protected function getPackageProviders($app): array
    {
        return [];
    }

    protected function getEnvironmentSetUp($app): void
    {
        parent::getEnvironmentSetUp($app);

        $app['config']->set('app.key', 'base64:'.base64_encode(str_repeat('n', 32)));
        $app['config']->set('cache.default', 'array');
        $app['config']->set('database.default', 'sqlite');
        $app['config']->set('database.connections.sqlite', [
            'driver' => 'sqlite',
            'database' => ':memory:',
            'prefix' => '',
            'foreign_key_constraints' => true,
        ]);

        // CI also runs the suite on MySQL, which production uses and SQLite cannot stand in for
        if (env('NINA_TEST_MYSQL_DATABASE')) {
            $app['config']->set('database.default', 'mysql');
            $app['config']->set('database.connections.mysql', array_merge($app['config']->get('database.connections.mysql'), [
                'host' => env('NINA_TEST_MYSQL_HOST', '127.0.0.1'),
                'port' => env('NINA_TEST_MYSQL_PORT', 3306),
                'database' => env('NINA_TEST_MYSQL_DATABASE'),
                'username' => env('NINA_TEST_MYSQL_USERNAME', 'root'),
                'password' => env('NINA_TEST_MYSQL_PASSWORD', ''),
            ]));
        }

        $app['config']->set('session.driver', 'array');
        $app['config']->set('queue.default', 'sync');
        $app['config']->set('mail.default', 'array');
    }
}
