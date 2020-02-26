<?php

namespace App;

class Product extends Base
{
    use \Illuminate\Database\Eloquent\SoftDeletes;

    /*
     * Attribute relationsip
     */
    public function productAttributes() {
        return $this->hasMany(ProductAttribute::class);
    }

    /*
     * Option relationsip
     */
    public function productOptions() {
        return $this->hasMany(ProductOption::class);
    }

    /*
     * Category relationsip
     */
    public function category() {
        return $this->belongsTo(Category::class);
    }

}
