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
    use \MrJohnMain\Nina\Traits\Purchasable;
    use \Illuminate\Database\Eloquent\SoftDeletes;

    protected $temp_id;

    /** What a form called this, which for a new one is not the ID it was saved with */
    public $form_id;

    /** What its images are sent under */
    public function getIdentifierAttribute() {
        return $this->form_id ?? $this->id;
    }

    /*
     * Product relationship
     */
    public function product() {
        return $this->belongsTo(Product::class);
    }

    /*
     * Product option type relationship
     */
    public function optionType() {
        return $this->belongsTo(ProductOptionType::class, 'product_option_type_id');
    }

    /*
     * Product option type relationship
     */
    public function value() {
        return $this->belongsTo(ProductOptionTypeValue::class, 'product_option_type_value_id');
    }

    /**
     * What it is, such as Size: Large
     * @return string
     */
    public function getNameAttribute() {
        return $this->optionType?->name . ': ' . $this->value?->name;
    }

    /**
     * Check if it can be chosen
     * @return boolean
     */
    public function getIsAvailableAttribute() {
        return $this->active && !$this->trashed() && $this->value && $this->optionType?->active;
    }

    /**
     * How much it changes the product's cost by, which is nothing if it has no cost of its own
     * @param \MrJohnMain\Nina\Models\Product $product Product
     * @return float
     */
    public function difference($product) {
        return $this->cost > 0 ? (float) $this->cost - (float) $product->cost : 0.0;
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
