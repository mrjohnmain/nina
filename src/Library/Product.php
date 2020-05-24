<?php

namespace MrJohnMain\Nina\Library;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Product
{
    /*
     * Count products
     * @return integer
     */
    public static function count() {
        return \MrJohnMain\Nina\Models\Product::active()->count();
    }
    /*
     * Featured products
     * @return string
     */
    public static function featured($limit = 10) {
        return \MrJohnMain\Nina\Models\Product::featured()->active()->limit(10)->get();
    }

    /*
     * Most popular products
     * @return string
     */
    public static function popular($limit = 10) {
        return \MrJohnMain\Nina\Models\Product::featured()->active()->popularity()->limit(10)->get();
    }
}
