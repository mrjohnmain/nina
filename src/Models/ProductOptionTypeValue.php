<?php

namespace MrJohnMain\Nina\Models;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class ProductOptionTypeValue extends Base
{
    use \MrJohnMain\Nina\Traits\Active;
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
