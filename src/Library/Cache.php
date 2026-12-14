<?php

namespace MrJohnMain\Nina\Library;

use \MrJohnMain\Nina\Models\Tag;
use \MrJohnMain\Nina\Models\Page;
use \MrJohnMain\Nina\Models\Post;
use \MrJohnMain\Nina\Models\Article;
use \MrJohnMain\Nina\Models\Product;
use \MrJohnMain\Nina\Models\Category;
use \MrJohnMain\Nina\Models\PublishDate;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Cache
{
    /*
     * Recache all categories
     */
    public static function categories() {

        // Each one recalculates its whole tree
        Category::whereNull('parent_id')->get()->each->cache();
    }

    /*
     * Recache all tags
     */
    public static function tags() {

        Tag::cursor()->each(function($tag) {
            $tag->cache();
        });
    }
    /*
     * Recache all publish dates
     */
    public static function publishDates() {

        PublishDate::cursor()->each(function($publish_date) {
            $publish_date->cache();
        });
    }

    /*
     * Recache all collateral, of the components the site uses, as only they have tables
     */
    public static function collateral() {

        foreach(['article' => Article::class, 'page' => Page::class, 'post' => Post::class, 'product' => Product::class] as $component => $class) {
            if(Component::enabled($component)) {
                $class::cursor()->each(fn($record) => $record->cache());
            }
        }
    }
}
