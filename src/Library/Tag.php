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
     * Find visible records
     * @param string $type Type
     * @param \MrJohnMain\Nina\Models\Tag $tag Tag
     * @return \Collection
     */
    public static function visibleRecords($type, $tag) {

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
}
