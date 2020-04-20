<?php

namespace MrJohnMain\Nina\Providers;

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
        \App\Category::observe(\MrJohnMain\Nina\Observers\CategoryObserver::class);
        \App\Product::observe(\MrJohnMain\Nina\Observers\ProductObserver::class);
        \App\Basket::observe(\MrJohnMain\Nina\Observers\BasketObserver::class);
        \App\Order::observe(\MrJohnMain\Nina\Observers\OrderObserver::class);
        \App\Help::observe(\MrJohnMain\Nina\Observers\HelpObserver::class);
        \App\HelpComment::observe(\MrJohnMain\Nina\Observers\HelpCommentObserver::class);
        \App\Image::observe(\MrJohnMain\Nina\Observers\ImageObserver::class);
        \App\LogAccess::observe(\MrJohnMain\Nina\Observers\IpObserver::class);
    }
}
