<?php

namespace App\Helper;

class Text
{
    /*
     * Find and format for embed
     * @param string $reference Reference
     * @return string
     */
    public static function embed($reference) {
        return \App\Library\Util::parse(\App\Text::textFromReference($reference));
    }

    /*
     * Find and format current route for embed
     * @return string
     */
    public static function forRoute() {
        return self::embed(\Route::currentRouteName());
    }
}
