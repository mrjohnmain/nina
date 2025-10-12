<?php

namespace MrJohnMain\Nina\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;
use Laravel\Passport\Passport;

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

        Passport::enablePasswordGrant();

        Paginator::useBootstrapFive();

        $this->loadRoutesFrom($base_dir . '/routes/web.php');

        $this->loadViewsFrom($base_dir . '/resources/views', 'nina');

        $this->publishes([
            $base_dir . '/config/nina.php' => config_path('nina.php'),
        ], 'config');
 
        $this->publishes([
            $base_dir . '/resources/lang' => lang_path('vendor/nina'),
        ], 'lang');

        $this->publishes([
            $base_dir . '/public/css' => public_path('vendor/mrjohnmain/nina/css'),
            $base_dir . '/public/js' => public_path('vendor/mrjohnmain/nina/js'),
            $base_dir . '/public/webfonts' => public_path('vendor/mrjohnmain/nina/webfonts'),
            $base_dir . '/public/images' => public_path('vendor/mrjohnmain/nina/images'),
            $base_dir . '/public/tinymce' => public_path('vendor/mrjohnmain/nina/tinymce'),
        ], 'assets');

        $this->publishes([
            $base_dir . '/database/migrations/' => database_path('migrations')
        ], 'migrations');

        $router = $this->app['router'];
        $router->pushMiddlewareToGroup('web', \MrJohnMain\Nina\Http\Middleware\View::class);
        $router->pushMiddlewareToGroup('web', \Spatie\CookieConsent\CookieConsentMiddleware::class);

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
                \MrJohnMain\Nina\Console\Commands\Git::class,
                \MrJohnMain\Nina\Console\Commands\YouTube::class,
            ]);
        }

        $this->loadTranslationsFrom(__DIR__ . '/../../resources/lang', 'nina');

        //\MrJohnMain\Nina\Models\Article::observe(\MrJohnMain\Nina\Observers\ArticleObserver::class);
        //\MrJohnMain\Nina\Models\Basket::observe(\MrJohnMain\Nina\Observers\BasketObserver::class);
        //\MrJohnMain\Nina\Models\Category::observe(\MrJohnMain\Nina\Observers\CategoryObserver::class);
        //\MrJohnMain\Nina\Models\File::observe(\MrJohnMain\Nina\Observers\FileObserver::class);
        //\MrJohnMain\Nina\Models\Form::observe(\MrJohnMain\Nina\Observers\FormObserver::class);
        //\MrJohnMain\Nina\Models\Gallery::observe(\MrJohnMain\Nina\Observers\GalleryObserver::class);
        //\MrJohnMain\Nina\Models\FormResponse::observe(\MrJohnMain\Nina\Observers\FormResponseObserver::class);
        //\MrJohnMain\Nina\Models\Help::observe(\MrJohnMain\Nina\Observers\HelpObserver::class);
        //\MrJohnMain\Nina\Models\HelpComment::observe(\MrJohnMain\Nina\Observers\HelpCommentObserver::class);
        //\MrJohnMain\Nina\Models\Image::observe(\MrJohnMain\Nina\Observers\ImageObserver::class);
        //\MrJohnMain\Nina\Models\Media::observe(\MrJohnMain\Nina\Observers\MediaObserver::class);
        //\MrJohnMain\Nina\Models\Order::observe(\MrJohnMain\Nina\Observers\OrderObserver::class);
        //\MrJohnMain\Nina\Models\Post::observe(\MrJohnMain\Nina\Observers\PostObserver::class);
        //\MrJohnMain\Nina\Models\Product::observe(\MrJohnMain\Nina\Observers\ProductObserver::class);
        //\MrJohnMain\Nina\Models\RegistrationToken::observe(\MrJohnMain\Nina\Observers\RegistrationTokenObserver::class);
        //\MrJohnMain\Nina\Models\Tag::observe(\MrJohnMain\Nina\Observers\TagObserver::class);
        //\MrJohnMain\Nina\Models\User::observe(\MrJohnMain\Nina\Observers\UserObserver::class);

        /*
        \MrJohnMain\Nina\Models\Article::observe(\MrJohnMain\Nina\Observers\CategorisableObserver::class);
        \MrJohnMain\Nina\Models\Post::observe(\MrJohnMain\Nina\Observers\CategorisableObserver::class);
        \MrJohnMain\Nina\Models\Product::observe(\MrJohnMain\Nina\Observers\CategorisableObserver::class);

        \MrJohnMain\Nina\Models\Article::observe(\MrJohnMain\Nina\Observers\TaggableObserver::class);
        \MrJohnMain\Nina\Models\Post::observe(\MrJohnMain\Nina\Observers\TaggableObserver::class);
        \MrJohnMain\Nina\Models\Product::observe(\MrJohnMain\Nina\Observers\TaggableObserver::class);

        \MrJohnMain\Nina\Models\Article::observe(\MrJohnMain\Nina\Observers\MediableObserver::class);
        \MrJohnMain\Nina\Models\Faq::observe(\MrJohnMain\Nina\Observers\MediableObserver::class);
        \MrJohnMain\Nina\Models\Form::observe(\MrJohnMain\Nina\Observers\MediableObserver::class);
        \MrJohnMain\Nina\Models\Page::observe(\MrJohnMain\Nina\Observers\MediableObserver::class);
        \MrJohnMain\Nina\Models\Post::observe(\MrJohnMain\Nina\Observers\MediableObserver::class);

        \MrJohnMain\Nina\Models\Article::observe(\MrJohnMain\Nina\Observers\CollatoralObserver::class);
        \MrJohnMain\Nina\Models\Page::observe(\MrJohnMain\Nina\Observers\CollatoralObserver::class);
        \MrJohnMain\Nina\Models\Post::observe(\MrJohnMain\Nina\Observers\CollatoralObserver::class);
        \MrJohnMain\Nina\Models\Product::observe(\MrJohnMain\Nina\Observers\CollatoralObserver::class);

        \MrJohnMain\Nina\Models\Article::observe(\MrJohnMain\Nina\Observers\ImageableObserver::class);
        \MrJohnMain\Nina\Models\Gallery::observe(\MrJohnMain\Nina\Observers\ImageableObserver::class);
        \MrJohnMain\Nina\Models\Media::observe(\MrJohnMain\Nina\Observers\ImageableObserver::class);
        \MrJohnMain\Nina\Models\Page::observe(\MrJohnMain\Nina\Observers\ImageableObserver::class);
        \MrJohnMain\Nina\Models\Post::observe(\MrJohnMain\Nina\Observers\ImageableObserver::class);
        \MrJohnMain\Nina\Models\Product::observe(\MrJohnMain\Nina\Observers\ImageableObserver::class);

        \MrJohnMain\Nina\Models\Article::observe(\MrJohnMain\Nina\Observers\IdentifiableObserver::class);
        \MrJohnMain\Nina\Models\Faq::observe(\MrJohnMain\Nina\Observers\IdentifiableObserver::class);
        \MrJohnMain\Nina\Models\Form::observe(\MrJohnMain\Nina\Observers\IdentifiableObserver::class);
        \MrJohnMain\Nina\Models\Gallery::observe(\MrJohnMain\Nina\Observers\IdentifiableObserver::class);
        \MrJohnMain\Nina\Models\Media::observe(\MrJohnMain\Nina\Observers\IdentifiableObserver::class);
        \MrJohnMain\Nina\Models\Page::observe(\MrJohnMain\Nina\Observers\IdentifiableObserver::class);
        \MrJohnMain\Nina\Models\Post::observe(\MrJohnMain\Nina\Observers\IdentifiableObserver::class);
        \MrJohnMain\Nina\Models\Product::observe(\MrJohnMain\Nina\Observers\IdentifiableObserver::class);

        \MrJohnMain\Nina\Models\Article::observe(\MrJohnMain\Nina\Observers\FileableObserver::class);
        \MrJohnMain\Nina\Models\Product::observe(\MrJohnMain\Nina\Observers\FileableObserver::class);

        \MrJohnMain\Nina\Models\Article::observe(\MrJohnMain\Nina\Observers\PurchasableObserver::class);
        \MrJohnMain\Nina\Models\Product::observe(\MrJohnMain\Nina\Observers\PurchasableObserver::class);


        \MrJohnMain\Nina\Models\LogAccess::observe(\MrJohnMain\Nina\Observers\IpObserver::class);
        \MrJohnMain\Nina\Models\LogActivity::observe(\MrJohnMain\Nina\Observers\IpObserver::class);
        \MrJohnMain\Nina\Models\LogView::observe(\MrJohnMain\Nina\Observers\IpObserver::class);
        \MrJohnMain\Nina\Models\FormResponse::observe(\MrJohnMain\Nina\Observers\IpObserver::class);

        \MrJohnMain\Nina\Models\LogActivity::observe(\MrJohnMain\Nina\Observers\AgentObserver::class);
        \MrJohnMain\Nina\Models\LogAccess::observe(\MrJohnMain\Nina\Observers\AgentObserver::class);
        */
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
        $loader->alias('Article', \MrJohnMain\Nina\Library\Article::class);
        $loader->alias('Category', \MrJohnMain\Nina\Library\Category::class);
        $loader->alias('Date', \MrJohnMain\Nina\Library\Date::class);
        $loader->alias('FAQ', \MrJohnMain\Nina\Library\FAQ::class);
        $loader->alias('Git', \MrJohnMain\Nina\Library\Git::class);
        $loader->alias('Information', \MrJohnMain\Nina\Library\Information::class);
        $loader->alias('Media', \MrJohnMain\Nina\Library\Media::class);
        $loader->alias('Menu', \MrJohnMain\Nina\Library\Menu::class);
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
