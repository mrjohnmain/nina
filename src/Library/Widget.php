<?php

namespace MrJohnMain\Nina\Library;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Widget {

    /**
     * Load widget
     * @param string $type The wiget type
     * @param string $reference The widget reference
     * @return boolean
     */
    protected static function load($type, $reference = null) {
        $local_class = '\App\Widgets\\' . Str::studly($type);
        $core_class = '\MrJohnMain\Nina\Widgets\\' . Str::studly($type);

        if(class_exists($local_class)) {
            return $local_class::load($reference);
        }

        if(class_exists($core_class)) {
            return $core_class::load($reference);
        }

        return false;
    }

    /**
     * Render widget
     * @param string $type The wiget type
     * @param string $reference The widget reference
     * @return boolean
     */
    public static function render($type, $reference) {
        if($widget = self::load($type, $reference)) {
            return $widget->render();
        }

        return false;
    }

    /**
     * Process widget
     * @param Request $request Request
     * @param string $type The wiget type
     * @param string $reference The widget reference
     * @return boolean
     */
    public static function process($request, $type, $reference) {
        if($widget = self::load($type, $reference)) {
            return $widget->process($request);
        }

        return false;
    }

    /**
     * Render widgets by reference
     * @param string $method The method call
     * @param array $parameters Parameters
     * @return mixed
     */
    public static function __callStatic($method, $parameters) {
        $reference = count($parameters) ? $parameters[0] : null;
        
        return self::render($method, $reference);
    }
}