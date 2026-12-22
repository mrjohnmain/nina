<?php

namespace MrJohnMain\Nina\Providers;

use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class AppServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap the application events.
     *
     * @return void
     */
    public function boot()
    {
        $base_dir = __DIR__ . '/../..';

        Paginator::useBootstrapFive();

        $this->callAfterResolving(\Illuminate\Contracts\Debug\ExceptionHandler::class, function($handler) {
            if(method_exists($handler, 'reportable')) {
                $handler->reportable(fn(\Throwable $exception) => \MrJohnMain\Nina\Library\ErrorEmail::send($exception));
            }
        });

        // Otherwise Inertia keeps a copy of what every admin page was given, in storage, on a local site
        if(config('inertia.devtools.enabled') === null) {
            config(['inertia.devtools.enabled' => false]);
        }

        \Laravel\Cashier\Cashier::useCustomerModel(\MrJohnMain\Nina\Helpers\User::model());

        \Illuminate\Support\Facades\Event::listen(Registered::class, SendEmailVerificationNotification::class);

        $this->loadViewsFrom($base_dir . '/resources/views', 'nina');

        // The package's own copy has an inline script with no way to give it a CSP nonce
        if(!is_dir(resource_path('views/vendor/cookie-consent'))) {
            view()->prependNamespace('cookie-consent', $base_dir . '/resources/views/vendor/cookie-consent');
        }

        $this->publishes([
            $base_dir . '/config/nina.php' => config_path('nina.php'),
        ], 'config');

        // Keep the site's queue definitions local, while allowing them to be
        // refreshed deliberately from NINA when its shared defaults change.
        $this->publishes([
            $base_dir . '/config/queue.php' => config_path('queue.php'),
        ], 'nina-queue');
 
        $this->publishes([
            $base_dir . '/resources/lang' => lang_path('vendor/nina'),
        ], 'lang');

        if(config('nina.components.billing')) {
            $this->loadMigrationsFrom(dirname((new \ReflectionClass(\Laravel\Cashier\Cashier::class))->getFileName(), 2) . '/database/migrations');
        }

        foreach(glob($base_dir . '/database/migrations/baseline/*.php') as $migration) {
            preg_match('/_nina_(\w+)_tables\.php$/', $migration, $component);

            if($component[1] === 'core' || \MrJohnMain\Nina\Library\Component::enabled($component[1])) {
                $this->loadMigrationsFrom($migration);
            }
        }

        // Changes to tables after the baseline, which nina:adopt-migrations leaves to run on an adopted database
        $this->loadMigrationsFrom($base_dir . '/database/migrations/updates');

        // Those for one component wait until it is on, as its tables do not exist before then
        foreach(glob($base_dir . '/database/migrations/updates/*', GLOB_ONLYDIR) as $directory) {
            if(\MrJohnMain\Nina\Library\Component::enabled(basename($directory))) {
                $this->loadMigrationsFrom($directory);
            }
        }

        if(config('nina.components.commerce')) {
            \Illuminate\Support\Facades\Event::listen(\Illuminate\Auth\Events\Login::class, fn($event) => \MrJohnMain\Nina\Library\Basket::claim($event->user));
            \Illuminate\Support\Facades\Event::listen(\Laravel\Cashier\Events\WebhookReceived::class, \MrJohnMain\Nina\Listeners\StripeWebhook::class);

            // So that cashier:webhook asks Stripe for the events this site needs
            config(['cashier.webhook.events' => array_values(array_unique(array_merge(
                config('nina.components.billing') ? config('cashier.webhook.events', []) : [],
                \MrJohnMain\Nina\Listeners\StripeWebhook::EVENTS
            )))]);
        }

        $this->app->make(\Illuminate\Contracts\Http\Kernel::class)->prependMiddleware(\MrJohnMain\Nina\Http\Middleware\TrustHosts::class);

        // Through the kernel, because anything that later syncs the kernel to the router drops middleware pushed there directly
        $kernel = $this->app->make(\Illuminate\Contracts\Http\Kernel::class);
        if(config('nina.components.visits')) {
            $kernel->pushMiddleware(\MrJohnMain\Nina\Http\Middleware\RecordVisit::class);
        }

        $kernel->appendMiddlewareToGroup('web', \MrJohnMain\Nina\Http\Middleware\ContentSecurityPolicy::class);
        $kernel->appendMiddlewareToGroup('web', \MrJohnMain\Nina\Http\Middleware\EnsureActive::class);
        $kernel->appendMiddlewareToGroup('web', \MrJohnMain\Nina\Http\Middleware\View::class);
        $kernel->appendMiddlewareToGroup('web', \Spatie\CookieConsent\CookieConsentMiddleware::class);

        $router = $this->app['router'];

        $router->aliasMiddleware('component', \MrJohnMain\Nina\Http\Middleware\Component::class);
        $router->aliasMiddleware('author', \MrJohnMain\Nina\Http\Middleware\Author::class);
        $router->aliasMiddleware('admin', \MrJohnMain\Nina\Http\Middleware\Admin::class);
        $router->aliasMiddleware('super', \MrJohnMain\Nina\Http\Middleware\Super::class);
        $router->aliasMiddleware('mega', \MrJohnMain\Nina\Http\Middleware\Mega::class);
        $router->aliasMiddleware('log', \MrJohnMain\Nina\Http\Middleware\Log::class);
        $router->aliasMiddleware('image', \MrJohnMain\Nina\Http\Middleware\Image::class);

        if ($this->app->runningInConsole()) {
            $this->commands([
                \MrJohnMain\Nina\Console\Commands\GenerateSitemap::class,
                \MrJohnMain\Nina\Console\Commands\Cache::class,
                \MrJohnMain\Nina\Console\Commands\CacheNinaVersion::class,
                \MrJohnMain\Nina\Console\Commands\Upgrade::class,
                \MrJohnMain\Nina\Console\Commands\PruneLogs::class,
                \MrJohnMain\Nina\Console\Commands\AdoptMigrations::class,
                \MrJohnMain\Nina\Console\Commands\PruneTasks::class,
                \MrJohnMain\Nina\Console\Commands\TestEmail::class,
                \MrJohnMain\Nina\Console\Commands\ReconcileOrders::class,
                \MrJohnMain\Nina\Console\Commands\Install::class,
                \MrJohnMain\Nina\Console\Commands\MigrateData::class,
                \MrJohnMain\Nina\Console\Commands\Doctor::class,
                \MrJohnMain\Nina\Console\Commands\Component::class,
                \MrJohnMain\Nina\Console\Commands\View::class,
                \MrJohnMain\Nina\Console\Commands\Docs::class,
                \MrJohnMain\Nina\Console\Commands\YouTube::class,
            ]);
        }

        $this->loadTranslationsFrom(__DIR__ . '/../../resources/lang', 'nina');
    }

    /**
     * Register the service provider.
     *
     * @return void
     */
    public function register()
    {
        $this->app->extend('view.finder', fn($finder, $app) => new \MrJohnMain\Nina\Foundation\ViewFinder($app['files'], $finder->getPaths(), $finder->getExtensions()));

        // Deep, so that a site's published file gains every default it does not mention
        config(['nina' => array_replace_recursive(require __DIR__ . '/../../config/nina.php', config('nina', []))]);

        // A site's config file may override individual defaults, but it should not
        // prevent NINA from supplying settings that the file does not define.
        // This is especially important for queue.cache and queue.notification:
        // Laravel applications normally have their own config/queue.php.
        foreach (require __DIR__.'/../../config/site-defaults.php' as $file => $values) {
            foreach ($values as $key => $value) {
                $configKey = $file.'.'.$key;

                if (! $this->app['config']->has($configKey)) {
                    $this->app['config']->set($configKey, $value);
                }
            }
        }

        // Laravel's newer application skeletons default to App\Models\User.
        // Some existing NINA sites keep their host model at App\User instead.
        // Replace only the stale framework placeholder, never an intentional
        // custom model configured by the site.
        $configuredUserModel = config('auth.providers.users.model');
        if (
            $configuredUserModel === \App\Models\User::class
            && ! class_exists($configuredUserModel)
            && class_exists(\App\User::class)
        ) {
            config(['auth.providers.users.model' => \App\User::class]);
        }

        // Older sites' config/auth.php still names the table NINA has since renamed
        if (config('auth.passwords.users.table') === 'password_resets') {
            config(['auth.passwords.users.table' => 'password_reset_tokens']);
        }

        /*
         * Create aliases for the dependency.
         */
        // Stripe's webhook should not exist on a site that takes no payments
        if(!config('nina.components.billing') && !config('nina.components.commerce')) {
            \Laravel\Cashier\Cashier::ignoreRoutes();
        }

        $loader = \Illuminate\Foundation\AliasLoader::getInstance();

        $loader->alias('Eloquent', \Illuminate\Database\Eloquent\Model::class);

        $loader->alias('Carbon', 'Carbon\Carbon');
        $loader->alias('Controller', 'Illuminate\Routing\Controller');
        $loader->alias('Article', \MrJohnMain\Nina\Library\Article::class);
        $loader->alias('Basket', \MrJohnMain\Nina\Library\Basket::class);
        $loader->alias('Category', \MrJohnMain\Nina\Library\Category::class);
        $loader->alias('FAQ', \MrJohnMain\Nina\Library\FAQ::class);
        $loader->alias('Git', \MrJohnMain\Nina\Library\Git::class);
        $loader->alias('Information', \MrJohnMain\Nina\Library\Information::class);
        $loader->alias('Media', \MrJohnMain\Nina\Library\Media::class);
        $loader->alias('Prices', \MrJohnMain\Nina\Library\Prices::class);
        $loader->alias('Product', \MrJohnMain\Nina\Library\Product::class);
        $loader->alias('PublishDate', \MrJohnMain\Nina\Library\PublishDate::class);
        $loader->alias('Setting', \MrJohnMain\Nina\Library\Setting::class);
        $loader->alias('Tag', \MrJohnMain\Nina\Library\Tag::class);
        $loader->alias('Text', \MrJohnMain\Nina\Library\Text::class);
        $loader->alias('Util', \MrJohnMain\Nina\Library\Util::class);
        $loader->alias('Widget', \MrJohnMain\Nina\Library\Widget::class);
        
        $loader->alias('Calendar', \MrJohnMain\Nina\Models\Calendar::class);
        $loader->alias('Gallery', \MrJohnMain\Nina\Models\Gallery::class);
        $loader->alias('Link', \MrJohnMain\Nina\Models\Link::class);
        $loader->alias('Page', \MrJohnMain\Nina\Models\Page::class);
        $loader->alias('Post', \MrJohnMain\Nina\Models\Post::class);

        $loader->alias('NoCaptcha', \Anhskohbo\NoCaptcha\Facades\NoCaptcha::class);
    }
}
