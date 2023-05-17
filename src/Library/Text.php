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
     * @param boolean [$use_br=true] Include linebreaks
     * @return string
     */
    public static function embed($reference, $use_br = true) {
        return Util::parse(\MrJohnMain\Nina\Models\Text::textFromReference($reference), $use_br);
    }

    /*
     * Find and format current route for embed
     * @return string
     */
    public static function forRoute() {
        return self::embed(\Route::currentRouteName());
    }
}
