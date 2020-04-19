<?php
namespace App\Library;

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
        return (self::use('post') || self::use('page') || self::use('faq') || self::use('text'));
    }
}