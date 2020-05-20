<?php

namespace MrJohnMain\Nina\Library;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Text
{
    /*
     * Find and format for embed
     * @param string $reference Reference
     * @return string
     */
    public static function embed($reference) {
        return \MrJohnMain\Nina\Library\Util::parse(\MrJohnMain\Nina\Models\Text::textFromReference($reference));
    }

    /*
     * Find and format current route for embed
     * @return string
     */
    public static function forRoute() {
        return self::embed(\Route::currentRouteName());
    }
}
