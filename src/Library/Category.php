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
     * Option types and values in list
     * @param string [$type=product] Category type
     * @return array
     */
    public static function nested($type = 'product') {

        $values = [];

        if(!in_array($type, ['product', 'post', 'article']))
            return $values;

        foreach(\MrJohnMain\Nina\Models\Category::root()->sequenced()->where($type, true)->get() as $category) {

            $values[$category->id] = $category->name;

            foreach($category->descendantsForType($type) as $descendant) {
                $values[$descendant->id] = $descendant->hierarchical_name;
            }
        }

        return $values;
    }
}
