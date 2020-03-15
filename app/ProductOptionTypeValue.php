<?php

namespace App;

class ProductOptionTypeValue extends Base
{
    use \Illuminate\Database\Eloquent\SoftDeletes;

    /*
     * Product option relationsip
     */
    public function options() {
        return $this->hasMany(ProductOption::class);
    }

    /*
     * Product option relationsip
     */
    public function type() {
        return $this->belongsTo(ProductOptionType::class);
    }
}
