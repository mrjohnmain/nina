<?php

namespace MrJohnMain\Nina\Helpers;

class Category
{
    /*
     * Option types and values in list
     * @return array
     */
    public static function nested() {

        $values = [];

        foreach(\MrJohnMain\Nina\Models\Category::root()->sequenced()->get() as $category) {

            $values[$category->id] = $category->name;

            foreach($category->descendants as $descendant) {
                $values[$descendant->id] = $descendant->hierarchical_name;
            }
        }

        return $values;
    }
}