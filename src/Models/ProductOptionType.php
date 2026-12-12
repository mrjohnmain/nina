<?php

namespace MrJohnMain\Nina\Models;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class ProductOptionType extends Base
{
    use \MrJohnMain\Nina\Traits\Active;
    use \MrJohnMain\Nina\Traits\Editable;
    use \MrJohnMain\Nina\Traits\Orderable;
    use \MrJohnMain\Nina\Traits\Highlightable;
    use \Illuminate\Database\Eloquent\SoftDeletes;

    /**
     * Its form has its values on it
     */
    protected static function booted()
    {
        static::saved(fn($type) => $type->saveValues(request()));
    }

    /*
     * Shop relationship
     */
    public function shop() {
        return $this->belongsTo(Shop::class);
    }

    /*
     * Product option relationship
     */
    public function options() {
        return $this->hasMany(ProductOption::class);
    }

    /*
     * Active product option relationship
     */
    public function activeOptions() {
        return $this->options()->active();
    }

    /*
     * Product option type value relationship
     */
    public function values() {
        return $this->hasMany(ProductOptionTypeValue::class);
    }

    /*
     * Active product option type value relationship
     */
    public function activeValues() {
        return $this->values()->active();
    }

    /*
     * Values for product
     * @param \MrJohnMain\Nina\Models\Product $product Product
     * @return \Collection
     */
    public function valuesForProduct(Product $product) {
        return $this->values()->select('product_option_type_values.*')
                                    ->join('product_options', 'product_options.product_option_type_value_id', '=', 'product_option_type_values.id')
                                    ->where('product_options.product_id', $product->id);
    }

    /*
     * Active values for product
     * @param \MrJohnMain\Nina\Models\Product $product Product
     * @return \Collection
     */
    public function activeValuesForProduct($product) {
        return $this->activeValues()->select('product_option_type_values.*')
                                    ->join('product_options', 'product_options.product_option_type_value_id', '=', 'product_option_type_values.id')
                                    ->where('product_options.product_id', $product->id)
                                    ->where('product_options.active', true);
    }

    /*
     * Save values
     * @param \Request $request Request
     */
    public function saveValues($request) {
        if(is_array($request->product_option_type_value_delete)) {
            collect($request->product_option_type_value_delete)->each(function($id) {
                if(!is_numeric($id))
                    return;

                if($value = $this->values()->where('id', $id)->first())
                    $value->delete();
            });
        }

        if(is_array($request->product_option_type_value_id)) {

            foreach($request->product_option_type_value_id as $id) {

                $value = false;

                if(is_numeric($id))
                    $value = $this->values()->find($id);

                if(!$value)
                    $value = new ProductOptionTypeValue();

                $value->name = $request->input('product_option_type_value_name.' . $id);
                $value->reference = $request->input('product_option_type_value_reference.' . $id);
                $value->content = $request->input('product_option_type_value_content.' . $id);
                $value->active = $request->input('product_option_type_value_active.' . $id) ?: false;

                $this->values()->save($value);
            }
        }
    }
}
