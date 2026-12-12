<?php

namespace MrJohnMain\Nina\Models;

/**
 * How many there are of a product with one particular option of each type.
 *
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class ProductCombination extends Base
{
    /**
     * What identifies a combination, whatever order its options come in
     * @param iterable $options Options
     * @return string
     */
    public static function key($options) {
        return collect($options)->pluck('id')->sort()->implode('-');
    }

    /*
     * Product relationship
     */
    public function product() {
        return $this->belongsTo(Product::class);
    }

    /**
     * The IDs of its options
     * @return array
     */
    public function getOptionIdsAttribute() {
        return array_map('intval', explode('-', $this->options));
    }
}
