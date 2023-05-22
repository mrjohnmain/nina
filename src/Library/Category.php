<?php

namespace MrJohnMain\Nina\Library;

use \MrJohnMain\Nina\Models\Post;
use \MrJohnMain\Nina\Models\Article;
use \MrJohnMain\Nina\Models\Product;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Category
{
    /*
     * Nested categories for products
     * @return \Collection
     */
    public static function product() {
        $query = \MrJohnMain\Nina\Models\Category::product()->active()->root()->sequenced();

        if(\Auth::check())
            return $query->where('registered_live_product_count', '>', 0)->get();

        return $query->where('unregistered_live_product_count', '>', 0)->get();
    }

    /*
     * Nested categories for posts
     * @return \Collection
     */
    public static function post() {
        $query = \MrJohnMain\Nina\Models\Category::post()->active()->root()->sequenced();

        if(\Auth::check())
            return $query->where('registered_live_post_count', '>', 0)->get();

        return $query->where('unregistered_live_post_count', '>', 0)->get();
    }

    /*
     * Nested categories for articles
     * @return \Collection
     */
    public static function article() {
        $query = \MrJohnMain\Nina\Models\Category::article()->active()->root()->sequenced();

        if(\Auth::check())
            return $query->where('registered_live_article_count', '>', 0)->get();

        return $query->where('unregistered_live_article_count', '>', 0)->get();
    }

    /*
     * Nested categories for articles
     * @return \Collection
     */
    public static function articleNested() {
        return self::nested('article');
    }

    /*
     * Nested categories for posts
     * @return \Collection
     */
    public static function postNested() {
        return self::nested('post');
    }

    /*
     * Nested categories for products
     * @return \Collection
     */
    public static function productNested() {
        return self::nested('product');
    }

    /*
     * Nested categories for articles
     * @return \Collection
     */
    public static function articleVisibleNested() {
        return self::visible('article');
    }

    /*
     * Nested categories for posts
     * @return \Collection
     */
    public static function postVisibleNested() {
        return self::visible('post');
    }

    /*
     * Nested categories for products
     * @return \Collection
     */
    public static function productVisibleNested() {
        return self::visible('product');
    }

    /*
     * Root categories
     * @param string [$type=null] Category type
     * @return \Collection
     */
    public static function root($type = false) {

        if($type) {
            if(!in_array($type, ['product', 'post', 'article']))
                return collect([]);

            return \MrJohnMain\Nina\Models\Category::root()->active()->sequenced()->where($type, true)->get();
        }
        else {
            return \MrJohnMain\Nina\Models\Category::root()->active()->sequenced()->get();
        }
    }

    /*
     * Nested categories
     * @param string [$type=null] Category type
     * @return \Collection
     */
    public static function nested($type = null) {

        return self::root($type)->map(function($category) use ($type) {
            $category->nested = $category->hierarchicalDescendantsForType($type);
            return $category;
        })->filter();
    }

    /*
     * Nested visible categories
     * @param string [$type=null] Category type
     * @return \Collection
     */
    public static function visible($type = null) {

        return self::root($type)->map(function($category) use ($type) {
            if(!$category->is_visible)
                return false;

            if(!$category->hasCollatoral($type))
                return false;

            $category->nested = $category->visibleHierarchicalDescendantsForType($type);
            return $category;
        })->filter();
    }
}
