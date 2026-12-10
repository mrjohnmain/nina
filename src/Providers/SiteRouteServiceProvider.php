<?php

namespace MrJohnMain\Nina\Providers;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Route;

/**
 * Loads a site's own routes, after Nina's, so that a site's route wins any clash.
 */
class SiteRouteServiceProvider extends ServiceProvider
{
    protected $namespace = 'App\Http\Controllers';

    public function map()
    {
        if (is_file(base_path('routes/web.php'))) {
            Route::middleware('web')->namespace($this->namespace)->group(base_path('routes/web.php'));
        }
    }
}
