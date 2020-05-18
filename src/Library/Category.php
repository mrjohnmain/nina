<?php

namespace MrJohnMain\Nina\Library;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Category
{
    /*
     * Nested categories for articles
     * @return string
     */
    public static function article() {
        return \MrJohnMain\Nina\Library\Util::parse(\MrJohnMain\Nina\Models\Text::textFromReference($reference));
    }

    /*
     * Nested categories for posts
     * @return string
     */
    public static function post() {
        return self::embed(\Route::currentRouteName());
    }

    /*
     * Nested categories for products
     * @return string
     */
    public static function product() {

    }
}
