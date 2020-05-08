<?php

namespace MrJohnMain\Nina\Models;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class ProductAttribute extends Base
{
    use \MrJohnMain\Nina\Traits\Active;
    use \Illuminate\Database\Eloquent\SoftDeletes;

    protected $temp_id;

    /*
     * Product relationship
     */
    public function product() {
        return $this->belongsTo(Product::class);
    }

    /*
     * Product attribute type relationship
     */
    public function type() {
        return $this->belongsTo(ProductAttributeType::class);
    }

    /**
     * Scope a query to only include active records.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    /**
     * Scope a query to only include inactive records.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeInactive($query)
    {
        return $query->where('active', false);
    }

    /**
     * Get the PK or temp ID
     * @return integer|string
     */
    public function getIdAttribute($value) {
        if($value)
            return $value;

        if(!$this->temp_id)
            $this->temp_id = 'attribute-' . now()->format('YmdHis') . '-' . rand(0, 999);

        return $this->temp_id;
    }
}
