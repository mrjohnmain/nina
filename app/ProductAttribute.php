<?php

namespace App;

class ProductAttribute extends Base
{
    use \Illuminate\Database\Eloquent\SoftDeletes;

    /*
     * Product relationsip
     */
    public function product() {
        return $this->belongsTo(Product::class);
    }
}
