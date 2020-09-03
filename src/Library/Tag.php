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
        switch($type) {

            case 'product':
                return Product::select('products.*')
                                    ->active()->live()
                                    ->join('product_tags', 'products.article_id', '=', 'products.id')
                                    ->where('product_tags.name', 'LIKE', $tag_name)
                                    ->simplePaginate(15);

            case 'article':
                return Article::select('articles.*')
                                    ->active()->live()
                                    ->join('article_tags', 'article_tags.article_id', '=', 'articles.id')
                                    ->where('article_tags.name', 'LIKE', $tag_name)
                                    ->simplePaginate(15);

            case 'post':
            default:
                return Post::select('posts.*')
                                    ->active()->live()
                                    ->join('post_tags', 'post_tags.post_id', '=', 'posts.id')
                                    ->where('post_tags.name', 'LIKE', $tag_name)
                                    ->simplePaginate(15);
        }
    }
}
