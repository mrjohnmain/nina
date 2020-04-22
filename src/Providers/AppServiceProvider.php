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
        \MrJohnMain\Nina\Models\Category::observe(\MrJohnMain\Nina\Observers\CategoryObserver::class);
        \MrJohnMain\Nina\Models\Product::observe(\MrJohnMain\Nina\Observers\ProductObserver::class);
        \MrJohnMain\Nina\Models\Basket::observe(\MrJohnMain\Nina\Observers\BasketObserver::class);
        \MrJohnMain\Nina\Models\Order::observe(\MrJohnMain\Nina\Observers\OrderObserver::class);
        \MrJohnMain\Nina\Models\Help::observe(\MrJohnMain\Nina\Observers\HelpObserver::class);
        \MrJohnMain\Nina\Models\HelpComment::observe(\MrJohnMain\Nina\Observers\HelpCommentObserver::class);
        \MrJohnMain\Nina\Models\Image::observe(\MrJohnMain\Nina\Observers\ImageObserver::class);
        \MrJohnMain\Nina\Models\LogAccess::observe(\MrJohnMain\Nina\Observers\IpObserver::class);
    }
}
