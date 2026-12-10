<?php

namespace MrJohnMain\Nina\Foundation;

use Illuminate\Contracts\Console\Kernel as ConsoleKernel;
use Illuminate\Contracts\Debug\ExceptionHandler;
use Illuminate\Contracts\Http\Kernel as HttpKernel;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Bootstrap\RegisterProviders;
use MrJohnMain\Nina\Providers\SiteRouteServiceProvider;

/**
 * Builds a site's application, so that its bootstrap/app.php is one line. A site can
 * still replace any of these by defining the class in its usual place.
 *
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Site
{
    private const SITE_PROVIDER = \App\Providers\AppServiceProvider::class;

    public static function create(string $basePath): Application
    {
        $app = new Application($_ENV['APP_BASE_PATH'] ?? $basePath);

        $app->singleton(HttpKernel::class, self::siteClassOr(\App\Http\Kernel::class, \MrJohnMain\Nina\Http\Kernel::class));
        $app->singleton(ConsoleKernel::class, self::siteClassOr(\App\Console\Kernel::class, \MrJohnMain\Nina\Console\Kernel::class));
        $app->singleton(ExceptionHandler::class, self::siteClassOr(\App\Exceptions\Handler::class, \MrJohnMain\Nina\Exceptions\Handler::class));

        RegisterProviders::merge(array_filter([
            SiteRouteServiceProvider::class,
            class_exists(self::SITE_PROVIDER) ? self::SITE_PROVIDER : null,
        ]));

        return $app;
    }

    private static function siteClassOr(string $site, string $nina): string
    {
        return class_exists($site) ? $site : $nina;
    }
}
