<?php

namespace MrJohnMain\Nina\Library;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class FAQ
{
    /*
     * Get all applicable
     * @return \Collection
     */
    public static function all() {
        return \MrJohnMain\Nina\Models\Faq::active()->get();
    }

    /*
     * Count all applicable
     * @return \Collection
     */
    public static function count() {
        return \MrJohnMain\Nina\Models\Faq::active()->count();
    }
}
