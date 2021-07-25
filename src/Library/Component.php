<?php
namespace MrJohnMain\Nina\Library;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Component {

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