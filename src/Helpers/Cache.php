<?php

namespace MrJohnMain\Nina\Helpers;

class Cache
{
    /*
     * Cache category
     * @param \MrJohnMain\Nina\Models\Category $category Category
     */
    public static function category($category) {
        
        $hierarchical_name = $category->parents->push($category)->pluck('name')->implode(' | ');

        $data = [
                    'hierarchical_name' => $hierarchical_name,
                    'product_count' => $category->collatoralCount('product', true),
                    'post_count' => $category->collatoralCount('post', true),
                    'article_count' => $category->collatoralCount('article', true)
                ];

        \DB::table('categories')->where('id', $category->id)->update($data);

        foreach($category->children as $child) {
            self::category($child);
        }
    }

    /*
     * Cache categories against record
     * @param \MrJohnMain\Nina\Models\Base $record Record
     */
    public static function record($record) {
        foreach($record->categories as $category) {
            self::category($category);
        }
    }
}