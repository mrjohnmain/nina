<?php

namespace MrJohnMain\Nina\Library;

use Illuminate\Support\Str;
use MrJohnMain\Nina\Interfaces\Widget as WidgetInterface;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Widget {

    /**
     * What a widget type may be called. Types arrive in URLs, so nothing else may reach the autoloader.
     */
    public const TYPE_PATTERN = '[A-Za-z][A-Za-z0-9_-]*';

    /**
     * The widget class for a type: the site's own in App\Widgets, otherwise NINA's
     * @param string $type The widget type
     * @return string|null
     */
    public static function className($type) {
        if(!is_string($type) || !preg_match('/^' . self::TYPE_PATTERN . '$/', $type)) {
            return null;
        }

        foreach(['App\\Widgets\\', 'MrJohnMain\\Nina\\Widgets\\'] as $namespace) {
            $class = $namespace . Str::studly($type);

            if(class_exists($class) && is_subclass_of($class, WidgetInterface::class)) {
                return $class;
            }
        }

        return null;
    }

    /**
     * NINA's frontend scripts and styles, the first time a widget is drawn in a request, so that a widget needs
     * nothing else on the page. A page whose layout loads them too is unaffected, as browsers run a script once.
     * @return string Vite's tags, or nothing where they are already out, turned off or there is no build
     */
    public static function assets() {
        $entry = config('nina.widgets.assets', 'resources/js/nina-app.js');

        if(!$entry || request()->attributes->get('nina.widget-assets')) {
            return '';
        }

        request()->attributes->set('nina.widget-assets', true);

        try {
            return (string) app(\Illuminate\Foundation\Vite::class)($entry);
        }
        catch(\Exception $e) {
            // Such as a site that has not been built, where there is nothing to load
            return '';
        }
    }

    /**
     * Whether widgets that take sign-ups ask for a captcha, which is never locally
     * @return boolean
     */
    public static function captcha() {
        return config('nina.widgets.captcha') && !app()->isLocal();
    }

    /**
     * Load widget
     * @param string $type The widget type
     * @param string $reference The widget reference
     * @param array [$options=[]] Options for widgets that take them, which others ignore
     * @return WidgetInterface|false
     */
    protected static function load($type, $reference = null, array $options = []) {
        $class = self::className($type);

        return $class ? $class::load($reference, $options) : false;
    }

    /**
     * Render widget
     * @param string $type The widget type
     * @param string $reference The widget reference
     * @param array [$options=[]] Options, such as ['choose' => false] for dice
     * @return string|false
     */
    public static function render($type, $reference = null, array $options = []) {
        if($widget = self::load($type, $reference, $options)) {
            $html = $widget->render();

            WidgetUsage::record($type, 'view', $reference);

            return self::assets() . $html;
        }

        return false;
    }

    /**
     * Process widget
     * @param \Illuminate\Http\Request $request Request
     * @param string $type The widget type
     * @param string $reference The widget reference
     * @return mixed
     */
    public static function process($request, $type, $reference = null) {
        if($widget = self::load($type, $reference)) {
            $response = $widget->process($request);

            // A filled-in honeypot looks as though it worked, but is not a use
            if($response && !$request->filled('hny')) {
                WidgetUsage::record($type, 'submit', $reference);
            }

            return $response;
        }

        return false;
    }

    /**
     * Render widgets by type, such as Widget::form('contact') or Widget::dice('2d6', ['choose' => false])
     * @param string $method The widget type
     * @param array $parameters Its reference and options, if any
     * @return string|false
     */
    public static function __callStatic($method, $parameters) {
        return self::render($method, $parameters[0] ?? null, (array) ($parameters[1] ?? []));
    }
}
