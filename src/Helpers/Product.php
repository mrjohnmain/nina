<?php

namespace MrJohnMain\Nina\Helpers;

use \MrJohnMain\Nina\Models\ProductOptionType;

class Product
{
    /*
     * Option types and values in list
     * @return array
     */
    public static function optionTypeValues() {

        $values = [];

        foreach(ProductOptionType::active()->ordered()->get() as $option_type) {

            foreach($option_type->values as $value) {
                $values[$value->id] = $option_type->name . ' - ' . $value->name;
            }
        }

        return $values;
    }
}