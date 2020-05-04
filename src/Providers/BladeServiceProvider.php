<?php namespace MrJohnMain\Nina\Providers;

use Illuminate\Support\ServiceProvider;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class BladeServiceProvider extends ServiceProvider
{
    public function boot()
    {
        /* @eval($var++) */
        \Blade::extend(function($view)
        {
            return preg_replace('/\{\?(.+)\?\}/', '<?php ${1}; ?>', $view);
        });
    }

    public function register()
    {
        //
    }
}