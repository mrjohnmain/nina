<?php

namespace MrJohnMain\Nina\Tests\Feature;

use Illuminate\Support\Facades\Route;
use MrJohnMain\Nina\Tests\FeatureTestCase;

/**
 * Visits every page that needs no parameters, as each kind of user. These pages
 * are otherwise only exercised by whichever host site happens to use them.
 */
class PagesTest extends FeatureTestCase
{
    /** Pages that change something, or depend on something outside the application. */
    private const SKIP = ['logout', 'admin/version', 'admin/search/clear', 'admin/category/resync', 'ajax/ping', 'api/user'];

    /** Only its form is used, inside a product's, so it has no page of its own. */
    private const WITHOUT_A_PAGE = ['admin/purchase-url'];

    private function serverErrors(): array
    {
        $errors = [];

        foreach (Route::getRoutes() as $route) {
            $uri = $route->uri();

            if (! in_array('GET', $route->methods()) || str_contains($uri, '{') || str_starts_with($uri, 'feed') || str_starts_with($uri, 'oauth') || str_starts_with($uri, 'stripe')
                || collect(array_merge(self::SKIP, self::WITHOUT_A_PAGE))->contains(fn ($skip) => str_starts_with($uri, $skip))) {
                continue;
            }

            $response = $this->get('/'.$uri);

            if ($response->getStatusCode() >= 500) {
                $errors[$uri] = $response->exception ? strtok($response->exception->getMessage(), "\n") : $response->getStatusCode();
            }
        }

        return $errors;
    }

    public function test_no_page_fails_for_guests(): void
    {
        $this->assertSame([], $this->serverErrors());
    }

    public function test_no_page_fails_for_users(): void
    {
        $this->actingAs($this->user());

        $this->assertSame([], $this->serverErrors());
    }

    public function test_no_page_fails_for_authors(): void
    {
        $this->actingAs($this->user(['level' => 1]));

        $this->assertSame([], $this->serverErrors());
    }

    public function test_no_page_fails_for_mega_admins(): void
    {
        $this->actingAs($this->user(['level' => 4]));

        $this->assertSame([], $this->serverErrors());
    }
}
