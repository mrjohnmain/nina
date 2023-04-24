<?php

namespace MrJohnMain\Nina\Library;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Text
{
    /*
     * Find and format title for embed
     * @param string $reference Reference
     * @return string
     */
    public static function title($reference) {
        return Util::parse(\MrJohnMain\Nina\Models\Text::titleFromReference($reference), false);
    }

    /*
     * Find and format for embed
     * @param string $reference Reference
     * @return string
     */
    public static function embed($reference) {
        return Util::parse(\MrJohnMain\Nina\Models\Text::textFromReference($reference), false);
    }

    /*
     * Find and format current route for embed
     * @return string
     */
    public static function forRoute() {
        return self::embed(\Route::currentRouteName());
    }
}
