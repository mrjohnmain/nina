<?php

namespace App;

class ProductOption extends Base
{
    use \Illuminate\Database\Eloquent\SoftDeletes;

    protected $temp_id;

    /*
     * Product relationsip
     */
    public function product() {
        return $this->belongsTo(Product::class);
    }

    /*
     * Product option type relationsip
     */
    public function type() {
        return $this->belongsTo(ProductOptionType::class);
    }

    /*
     * Product option type relationsip
     */
    public function value() {
        return $this->belongsTo(ProductOptionTypeValue::class);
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
            $this->temp_id = 'option-' . now()->format('YmdHis') . '-' . rand(0, 999);

        return $this->temp_id;
    }
}
