<?php

namespace MrJohnMain\Nina\Models;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class ProductTag extends Base
{
    /*
     * Product relationship
     */
    public function product() {
        return $this->belongsTo(Product::class);
    }
}
