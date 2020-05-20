<?php

namespace MrJohnMain\Nina\Library;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Article
{
    /*
     * Get all applicable
     * @return \Collection
     */
    public static function all() {
        return \MrJohnMain\Nina\Models\Article::active()->live()->permitted()->get();
    }

    /*
     * Count all applicable
     * @return \Collection
     */
    public static function count() {
        return \MrJohnMain\Nina\Models\Article::active()->live()->permitted()->count();
    }
}
