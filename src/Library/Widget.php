<?php

namespace MrJohnMain\Nina\Library;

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
    protected static function load($type, $reference) {
        $class = '\MrJohnMain\Nina\Widgets\\' . Str::studly($type);

        if(class_exists($class)) {
            return $class::load($reference);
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
     * @param string $type The wiget type
     * @param string $reference The widget reference
     * @return boolean
     */
    public static function process($type, $reference) {
        if($widget = self::load($type, $reference)) {
            return $widget->process();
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
        if(count($parameters) > 0) {
            return self::render($method, $parameters[0]);
        }

        return false;
    }
}