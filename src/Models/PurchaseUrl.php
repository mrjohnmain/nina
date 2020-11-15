<?php namespace MrJohnMain\Nina\Models;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class PurchaseUrl extends Base {

    use \MrJohnMain\Nina\Traits\Active;
    use \Illuminate\Database\Eloquent\SoftDeletes;

    protected $temp_id;

    protected $attributes = [
        'active' => true
    ];

    /**
     * Purchasable parent relationship
     */
    public function purchasable()
    {
        return $this->morphTo();
    }

    /*
     * Get label
     * @return string
     */
    public function getLabelAttribute($value) {
        return $value ?: 'Buy Now';
    }

    /**
     * Get the PK or temp ID
     * @return integer|string
     */
    public function getIdAttribute($value) {
        if($value)
            return $value;

        if(!$this->temp_id)
            $this->temp_id = 'purchase-url-' . now()->format('YmdHis') . '-' . rand(0, 999);

        return $this->temp_id;
    }
}
