<?php

namespace App;

class ProductOption extends Base
{
    use \Illuminate\Database\Eloquent\SoftDeletes;

    /*
     * Product relationsip
     */
    public function product() {
        return $this->belongsTo(Product::class);
    }
}
