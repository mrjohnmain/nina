<?php

namespace MrJohnMain\Nina\Tests;

use Illuminate\Foundation\Testing\RefreshDatabase;
use MrJohnMain\Nina\Models\User;

/**
 * Boots NINA as a host application would, with its providers, routes and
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
            \MrJohnMain\Html\HtmlServiceProvider::class,
            \Anhskohbo\NoCaptcha\NoCaptchaServiceProvider::class,
            \Spatie\CookieConsent\CookieConsentServiceProvider::class,
            \Spatie\Feed\FeedServiceProvider::class,
            \Inertia\ServiceProvider::class,
        ];
    }

    protected function getPackageAliases($app): array
    {
        return [
            'Form' => \MrJohnMain\Html\FormFacade::class,
            'Html' => \MrJohnMain\Html\HtmlFacade::class,
        ];
    }

    protected function getEnvironmentSetUp($app): void
    {
        parent::getEnvironmentSetUp($app);

        $app['config']->set('auth.providers.users.model', User::class);

        $app['config']->set('nina', require __DIR__.'/../config/nina.php');
        $app['config']->set('nina.auth.email-verification', true);

        foreach (array_keys($app['config']->get('nina.components')) as $component) {
            $app['config']->set('nina.components.'.$component, true);
        }
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    /** What one of the admin area's Vue pages is given */
    protected function panel(string $url): array
    {
        return $this->get($url, ['X-Inertia' => 'true'])->assertOk()->json('props');
    }

    /** Check for words anywhere in what one is given, as a person would see them */
    protected function assertPanelSees(string $url, array $words, array $without = []): void
    {
        $text = json_encode($this->panel($url), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

        foreach ($words as $word) {
            $this->assertStringContainsString($word, $text);
        }

        foreach ($without as $word) {
            $this->assertStringNotContainsString($word, $text);
        }
    }

    /** A field of a form, or of any part of a page */
    protected function panelField(string $url, string $name): ?array
    {
        $found = null;
        $look = function ($part) use (&$look, &$found, $name) {
            if (is_array($part)) {
                if (isset($part['path']) && implode('.', $part['path']) === $name) {
                    $found ??= $part;
                }

                array_walk($part, $look);
            }
        };
        $look($this->panel($url));

        return $found;
    }

    /** The navigation around an admin page, as [area => [page => url]]. Those someone is on are in $current */
    protected function menu(string $url, ?array &$current = null): array
    {
        $response = $this->get($url)->assertOk();
        preg_match('/data-shell="([^"]+)"/', $response->getContent(), $shell);
        $areas = $shell ? json_decode(html_entity_decode($shell[1], ENT_QUOTES), true)['areas'] : $this->panel($url)['shell']['areas'];
        $active = collect($areas)->firstWhere('active', true);
        $current = [$active['name'], collect($active['pages'])->firstWhere('active', true)['name'] ?? null];

        return collect($areas)->mapWithKeys(fn ($area) => [$area['name'] => array_column($area['pages'], 'url', 'name')])->all();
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
