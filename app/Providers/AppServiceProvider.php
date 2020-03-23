<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        \App\Category::observe(\App\Observers\CategoryObserver::class);
        \App\Product::observe(\App\Observers\ProductObserver::class);
        \App\Basket::observe(\App\Observers\BasketObserver::class);
        \App\Order::observe(\App\Observers\OrderObserver::class);
        \App\Help::observe(\App\Observers\HelpObserver::class);
        \App\HelpComment::observe(\App\Observers\HelpCommentObserver::class);
        \App\Image::observe(\App\Observers\ImageObserver::class);
        \App\LogAccess::observe(\App\Observers\IpObserver::class);
    }
}
