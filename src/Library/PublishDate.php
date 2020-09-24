<?php

namespace MrJohnMain\Nina\Library;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class PublishDate
{
    /*
     * Nested categories for products
     * @return \Collection
     */
    public static function product() {
        if(\Auth::check())
            return \MrJohnMain\Nina\Models\PublishDate::where('registered_live_product_count', '>', 0)->get();

        return \MrJohnMain\Nina\Models\PublishDate::where('unregistered_live_product_count', '>', 0)->get();
    }

    /*
     * Nested categories for posts
     * @return \Collection
     */
    public static function post() {
        if(\Auth::check())
            return \MrJohnMain\Nina\Models\PublishDate::where('registered_live_post_count', '>', 0)->get();

        return \MrJohnMain\Nina\Models\PublishDate::where('unregistered_live_post_count', '>', 0)->get();
    }

    /*
     * Nested categories for articles
     * @return \Collection
     */
    public static function article() {
        if(\Auth::check())
            return \MrJohnMain\Nina\Models\PublishDate::where('registered_live_article_count', '>', 0)->get();

        return \MrJohnMain\Nina\Models\PublishDate::where('unregistered_live_article_count', '>', 0)->get();
    }
    /*
     * Find visible records
     * @param string $type Type
     * @param \MrJohnMain\Nina\Models\PublishDate $publish_date Pubish date
     * @return \Collection
     */
    public static function visibleRecords($type, $publish_date) {

        switch($type) {

            case 'product':
                return $publish_date->products()->visible()->simplePaginate(15);

            case 'article':
                return $publish_date->articles()->visible()->simplePaginate(15);

            case 'post':
            default:
                return $publish_date->posts()->visible()->simplePaginate(15);
        }
    }
}
