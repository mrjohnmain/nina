<?php

namespace App;

class Product extends Base
{
    use \App\Trt\Active;
    use \App\Trt\Imageable;
    use \Illuminate\Database\Eloquent\SoftDeletes;

    protected $temp_id;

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
     * Category relationsip
     */
    public function categories() {
        return $this->belongsToMany(Category::class, 'product_categories');
    }

    /*
     * Check if authorised
     * @return boolean
     */
    public function isAuthorised() {
        return $this->active || (\Auth::check() && \Auth::user()->admin);
    }

    /*
     * Save attributes
     * @param \Request $request Request
     */
    public function saveAttributes($request) {
        if(is_array($request->product_attribute_delete)) {
            collect($request->product_attribute_delete)->each(function($id) {
                if(!is_numeric($id))
                    return;

                if($attribute = $this->attributes()->where('id', $id)->first())
                    $attribute->delete();
            });
        }

        if(is_array($request->product_attribute_id)) {

            foreach($request->product_attribute_id as $id) {
                $attribute = false;

                if(is_numeric($id))
                    $attribute = ProductAttribute::find($id);

                if(!$attribute)
                    $attribute = new ProductAttribute();

                $attribute->product_attribute_type_id = $request->input('product_attribute_type_id.' . $id);
                $attribute->content = $request->input('product_attribute_content.' . $id);
                $attribute->active = $request->input('product_attribute_active.' . $id) ?: false;

                $this->attributes()->save($attribute);
            }
        }
    }

    /*
     * Save options
     * @param \Request $request Request
     */
    public function saveOptions($request) {
        if(is_array($request->product_option_delete)) {
            collect($request->product_option_delete)->each(function($id) {
                if(!is_numeric($id))
                    return;

                if($option = $this->options()->where('id', $id)->first())
                    $option->delete();
            });
        }

        if(is_array($request->product_option_id)) {

            foreach($request->product_option_id as $id) {

                if($request->input('product_option_type_value_id.' . $id)) {
                    if($product_option_type_value = ProductOptionTypeValue::find($request->input('product_option_type_value_id.' . $id))) {

                        $option = false;

                        if(is_numeric($id))
                            $option = ProductOption::find($id);

                        if(!$option)
                            $option = new ProductOption();

                        $option->product_option_type_value_id = $product_option_type_value->id;
                        $option->product_option_type_id = $product_option_type_value->product_option_type_id;
                        $option->content = $request->input('product_option_content.' . $id);
                        $option->quantity = $request->input('product_option_quantity.' . $id);
                        $option->cost = $request->input('product_option_cost.' . $id);
                        $option->active = $request->input('product_option_active.' . $id) ?: false;

                        $option = $this->options()->save($option);
                        $option->saveImages($request);
                    }
                }
            }
        }
    }

    /**
     * Get the PK or temp ID
     * @return integer|string
     */
    public function getIdAttribute($value) {
        if($value)
            return $value;

        if(!$this->temp_id)
            $this->temp_id = 'product-' . now()->format('YmdHis') . '-' . rand(0, 999);

        return $this->temp_id;
    }

    /**
     * Get by reference
     * @param string $reference Reference
     * @return \App\Product
     */
    public static function getByReference($reference) {
        return self::where('reference', $reference)->first();
    }
}
