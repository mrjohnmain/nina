<?php

namespace MrJohnMain\Nina\Tests;

use Illuminate\Foundation\Testing\RefreshDatabase;
use MrJohnMain\Nina\Models\User;

/**
 * Boots Nina as a host application would, with its providers, routes and
 * migrations, so that behaviour across those layers can be tested.
 */
abstract class FeatureTestCase extends TestCase
{
    use RefreshDatabase;

    protected function getPackageProviders($app): array
    {
        return [
            \Laravel\Ui\UiServiceProvider::class,
            \MrJohnMain\Nina\Providers\AppServiceProvider::class,
            \MrJohnMain\Nina\Providers\RouteServiceProvider::class,
            \MrJohnMain\Nina\Providers\BladeServiceProvider::class,
            \MrJohnMain\Nina\Providers\DataMigrationServiceProvider::class,
            \MrJohnMain\Html\HtmlServiceProvider::class,
            \Anhskohbo\NoCaptcha\NoCaptchaServiceProvider::class,
            \Spatie\CookieConsent\CookieConsentServiceProvider::class,
            \Spatie\Feed\FeedServiceProvider::class,
            \Yajra\DataTables\DataTablesServiceProvider::class,
        ];
    }

    protected function getPackageAliases($app): array
    {
        return [
            'Form' => \MrJohnMain\Html\FormFacade::class,
            'Html' => \MrJohnMain\Html\HtmlFacade::class,
            'DataTables' => \Yajra\DataTables\Facades\DataTables::class,
        ];
    }

    protected function getEnvironmentSetUp($app): void
    {
        parent::getEnvironmentSetUp($app);

        $app['config']->set('auth.providers.users.model', User::class);

        $app['config']->set('nina', require __DIR__.'/../../config/nina.php');
        $app['config']->set('nina.auth.email-verification', true);

        foreach (array_keys($app['config']->get('nina.components')) as $component) {
            $app['config']->set('nina.components.'.$component, true);
        }
    }

    protected function defineDatabaseMigrations(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../../database/migrations');
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    protected function user(array $attributes = []): User
    {
        return User::withoutEvents(fn () => User::create(array_merge([
            'name' => 'Test User',
            'email' => uniqid('user').'@example.invalid',
            'password' => \Illuminate\Support\Facades\Hash::make('correct-password'),
            'active' => true,
            'level' => 0,
        ], $attributes)));
    }
}
