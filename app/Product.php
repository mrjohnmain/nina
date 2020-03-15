<?php

namespace App;

class Product extends Base
{
    use \Illuminate\Database\Eloquent\SoftDeletes;

    protected $temp_id;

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
     * Scope a query to sorty by name
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('name', 'asc');
    }

    /*
     * Attribute relationsip
     */
    public function attributes() {
        return $this->hasMany(ProductAttribute::class);
    }

    /*
     * Option relationsip
     */
    public function options() {
        return $this->hasMany(ProductOption::class);
    }

    /*
     * Image relationsip
     */
    public function images() {
        return $this->hasMany(ProductImage::class);
    }

    /*
     * Category relationsip
     */
    public function category() {
        return $this->belongsTo(Category::class);
    }

    /*
     * Thumbnail image
     * @return \Image|false
     */
    public function thumbnailImage() {
        if($image = $this->images()->first())
            return $image->thumbnail();
        
        return false;
    }

    /*
     * Preview image
     * @return \Image|false
     */
    public function previewImage() {
        if($image = $this->images()->first())
            return $image->preview();
        
        return false;
    }

    /*
     * Large image
     * @return \Image|false
     */
    public function largeImage() {
        if($image = $this->images()->first())
            return $image->large();
        
        return false;
    }

    /**
     * Get the PK or temp ID
     * @return integer|string
     */
    public function getIdAttribute($value) {
        if($value)
            return $value;

        if(!$this->temp_id)
            $this->temp_id = 'new-' . now()->format('YmdHis') . '-' . rand(0, 999);

        return $this->temp_id;
    }
}
