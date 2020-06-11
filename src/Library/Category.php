<?php

namespace MrJohnMain\Nina\Library;

use \MrJohnMain\Nina\Models\Article;
use \MrJohnMain\Nina\Models\Post;
use \MrJohnMain\Nina\Models\Product;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Category
{
    /*
     * Nested categories for articles
     * @return \Collection
     */
    public static function article() {
        return \MrJohnMain\Nina\Models\Category::article()->active()->root()->get();
    }

    /*
     * Nested categories for posts
     * @return \Collection
     */
    public static function post() {
        return \MrJohnMain\Nina\Models\Category::post()->active()->root()->get();
    }

    /*
     * Nested categories for products
     * @return \Collection
     */
    public static function product() {
        return \MrJohnMain\Nina\Models\Category::product()->active()->root()->get();
    }

    /*
     * Nested categories
     * @param string [$type=product] Category type
     * @return array
     */
    public static function nested($type = false) {

        if($type) {
            if(!in_array($type, ['product', 'post', 'article']))
                return [];

            $root_categories = \MrJohnMain\Nina\Models\Category::root()->sequenced()->where($type, true)->get();
        }
        else {
            $root_categories = \MrJohnMain\Nina\Models\Category::root()->sequenced()->get();
        }

        return $root_categories->map(function($child) use ($type) {
            $child->nested = $child->hierarchicalDescendantsForType($type);
            return $child;
        });
    }

    /*
     * Flattened categories
     * @param string [$type=product] Category type
     * @return array
     */
    public static function flat($type = false) {

        if($type) {
            if(!in_array($type, ['product', 'post', 'article']))
                return [];

            $root_categories = \MrJohnMain\Nina\Models\Category::root()->sequenced()->where($type, true)->get();
        }
        else {
            $root_categories = \MrJohnMain\Nina\Models\Category::root()->sequenced()->get();
        }

        return $root_categories->map(function($child) use ($type) {
            return $child->descendants;
        })->flatten();
    }
}
