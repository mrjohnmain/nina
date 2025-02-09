<?php

namespace MrJohnMain\Nina\Helpers;

use \MrJohnMain\Nina\Models\ProductOptionType;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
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