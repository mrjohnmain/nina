<?php

namespace MrJohnMain\Nina\Models;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class ProductOptionTypeValue extends Base
{
    use \MrJohnMain\Nina\Traits\Active;
    use \MrJohnMain\Nina\Traits\Referenceable;
    use \Illuminate\Database\Eloquent\SoftDeletes;

    protected $temp_id;

    /*
     * Product option relationship
     */
    public function options() {
        return $this->hasMany(ProductOption::class);
    }

    /*
     * Product option relationship
     */
    public function type() {
        return $this->belongsTo(ProductOptionType::class, 'product_option_type_id');
    }

    /**
     * Get the PK or temp ID
     * @return integer|string
     */
    public function getIdAttribute($value) {
        if($value)
            return $value;

        if(!$this->temp_id)
            $this->temp_id = 'option-type-value' . now()->format('YmdHis') . '-' . rand(0, 999);

        return $this->temp_id;
    }
}
