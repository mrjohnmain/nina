<?php

namespace MrJohnMain\Nina\Helpers;

class Product
{
    /*
     * Option types and values in list
     * @return array
     */
    public static function optionTypeValues() {

        $values = [];

        foreach(\MrJohnMain\Nina\Models\ProductOptionType::active()->ordered()->get() as $option_type) {

            foreach($option_type->values as $value) {
                $values[$value->id] = $option_type->name . ' - ' . $value->name;
            }
        }

        return $values;
    }
}