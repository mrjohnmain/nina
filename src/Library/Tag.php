<?php

namespace MrJohnMain\Nina\Library;

use MrJohnMain\Nina\Models\Post;
use MrJohnMain\Nina\Models\Article;
use MrJohnMain\Nina\Models\Product;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Tag
{
    /*
     * Find and format for embed
     * @param string $reference Reference
     * @return string
     */
    public static function displayRecords($type, $tag_name) {

        if($tag = \MrJohnMain\Nina\Models\Tag::where('reference', \Str::kebab($tag_name))->first()) {

            switch($type) {

                case 'product':
                    return $tag->products()->live()->simplePaginate(15);

                case 'article':
                    return $tag->articles()->live()->simplePaginate(15);

                case 'post':
                default:
                    return $tag->posts()->live()->simplePaginate(15);
            }
        }

        return false;
    }
}
