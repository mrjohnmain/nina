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
}
