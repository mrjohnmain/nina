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
        $app['config']->set('session.driver', 'array');
        $app['config']->set('queue.default', 'sync');
        $app['config']->set('mail.default', 'array');
    }
}
