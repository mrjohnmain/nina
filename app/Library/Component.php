<?php
namespace App\Library;

class Component {

    /**
     * Check if we use a given component
     * @param string $component The component name
     * @return string
     */
    public static function use($component) {
        return config('nina.components.' . $component);
    }
}