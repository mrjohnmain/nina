<?php
namespace MrJohnMain\Nina\Library;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Component {

    /**
     * Register routes for a component
     * @param string $component The component name
     * @param \Closure $routes The routes
     * @return void
     */
    public static function routes($component, $routes) {
        if(config('nina.routes.only-enabled-components') && !self::enabled($component)) {
            return;
        }

        \Illuminate\Support\Facades\Route::group(['middleware' => ['component:' . $component], 'record_type' => $component], $routes);
    }

    /**
     * Register the routes that serve a record's images at each size
     * @param string $type Record type
     * @return void
     */
    public static function imageRoutes($type) {
        $route = fn($uri, $action) => \Illuminate\Support\Facades\Route::get('{parent_id}/{image_id}/' . $uri, 'Record\ImageController@' . $action)->name($type . '.image.' . $action);

        foreach(['thumbnail', 'full', 'large', 'preview'] as $size) {
            $route($size, $size);
        }

        $route('width/{width}', 'width');
        $route('height/{height}', 'height');

        foreach(['scale', 'pad', 'crop'] as $operation) {
            $route($operation . '/{width}/{height}', $operation);
        }
    }

    /**
     * Check a component the same way as its route middleware
     * @param string $component The component name
     * @return boolean
     */
    public static function enabled($component) {
        return match($component) {
            'content' => self::useContent(),
            'category' => self::useCategories(),
            default => (bool) self::use($component),
        };
    }

    /**
     * Check if we use a given component
     * @param string $component The component name
     * @return boolean
     */
    public static function use($component) {
        return config('nina.components.' . $component);
    }

    /**
     * Check if we use content
     * @return boolean
     */
    public static function useContent() {
        return (self::use('post') || self::use('page') || self::use('article') || self::use('faq') || self::use('text') || self::use('gallery'));
    }

    /**
     * Check if we use categories
     * @return boolean
     */
    public static function useCategories() {
        return (self::useContent() || self::use('product'));
    }
}