<?php

namespace MrJohnMain\Nina;

use Illuminate\Support\ServiceProvider;

class NinaServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap the application events.
     *
     * @return void
     */
    public function boot()
    {
        $this->publishes([
            __DIR__ . '/../config/nina.php' => config_path('nina.php')
        ]);

        $this->loadRoutesFrom(__DIR__ . '/../routes/web.php');

        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'nina');

        $this->publishes([
            __DIR__ . '/../resources/assets' => public_path('vendor/mrjohnmain/nina'),
        ], 'public');

        $this->publishes([
            __DIR__ . '/../database/migrations/' => database_path('migrations')
        ], 'migrations');

        $router = $this->app['router'];
        $router->pushMiddlewareToGroup('web', \MrJohnMain\Nina\Http\Middleware\View::class);

        $router->middleware('component', \MrJohnMain\Nina\Http\Middleware\Component::class);
        $router->middleware('admin', \MrJohnMain\Nina\Http\Middleware\Admin::class);

        $this->loadTranslationsFrom(__DIR__ . '/../resources/lang', 'nina');
    }

    /**
     * Register the service provider.
     *
     * @return void
     */
    public function register()
    {
        $app = $this->app;

        /*
         * Create aliases for the dependency.
         */
        $loader = \Illuminate\Foundation\AliasLoader::getInstance();
        $loader->alias('Carbon', 'Carbon\Carbon');
        $loader->alias('Controller', 'Illuminate\Routing\Controller');
    }
}
