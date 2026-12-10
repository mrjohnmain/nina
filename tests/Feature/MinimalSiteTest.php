<?php

namespace MrJohnMain\Nina\Tests\Feature;

use Illuminate\Support\Facades\Route;
use MrJohnMain\Nina\Tests\FeatureTestCase;

/**
 * A site that has opted in to registering routes only for the components it uses.
 */
class MinimalSiteTest extends FeatureTestCase
{
    /** This site has fewer tables than the rest, so it cannot share their database. */
    protected function setUp(): void
    {
        \Illuminate\Foundation\Testing\RefreshDatabaseState::$migrated = false;

        parent::setUp();
    }

    protected function tearDown(): void
    {
        \Illuminate\Foundation\Testing\RefreshDatabaseState::$migrated = false;

        parent::tearDown();
    }

    protected function connectionsToTransact(): array
    {
        return [];
    }

    protected function getEnvironmentSetUp($app): void
    {
        parent::getEnvironmentSetUp($app);

        foreach (array_keys($app['config']->get('nina.components')) as $component) {
            $app['config']->set('nina.components.'.$component, false);
        }

        $app['config']->set('nina.components.registration', true);
        $app['config']->set('nina.routes.only-enabled-components', true);
    }

    public function test_routes_for_disabled_components_are_not_registered(): void
    {
        $this->assertFalse(Route::has('product.index'));
    }

    public function test_routes_for_enabled_components_are_registered(): void
    {
        $this->assertTrue(Route::has('admin.registration-token.index'));
    }

    public function test_a_host_route_is_not_caught_by_a_disabled_components_wildcard(): void
    {
        $this->get('/gallery/featured')->assertNotFound();
    }

    public function test_no_page_fails_with_most_components_off(): void
    {
        $this->actingAs($this->user(['level' => 4]));
        $errors = [];

        foreach (Route::getRoutes() as $route) {
            if (! in_array('GET', $route->methods()) || str_contains($route->uri(), '{') || in_array($route->uri(), ['logout', 'feed', 'admin/version/release', 'admin/search/clear', 'admin/qr/simple', 'api/user'])) {
                continue;
            }

            $response = $this->get('/'.$route->uri());

            if ($response->getStatusCode() >= 500) {
                $errors[$route->uri()] = $response->exception ? strtok($response->exception->getMessage(), "\n") : $response->getStatusCode();
            }
        }

        $this->assertSame([], $errors);
    }
}
