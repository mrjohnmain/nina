<?php

namespace MrJohnMain\Nina\Models;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class ProductOption extends Base
{
    use \MrJohnMain\Nina\Traits\Active;
    use \MrJohnMain\Nina\Traits\Imageable;
    use \Illuminate\Database\Eloquent\SoftDeletes;

    protected $temp_id;

    /*
     * Product relationship
     */
    public function product() {
        return $this->belongsTo(Product::class);
    }

    /*
     * Product option type relationship
     */
    public function type() {
        return $this->belongsTo(ProductOptionType::class);
    }

    /*
     * Product option type relationship
     */
    public function value() {
        return $this->belongsTo(ProductOptionTypeValue::class);
    }

    /**
     * Get the PK or temp ID
     * @return integer|string
     */
    public function getIdAttribute($value) {
        if($value)
            return $value;

        if(!$this->temp_id)
            $this->temp_id = 'option-' . now()->format('YmdHis') . '-' . rand(0, 999);

        return $this->temp_id;
    }
}
