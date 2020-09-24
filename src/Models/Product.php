<?php

namespace MrJohnMain\Nina\Models;

use Spatie\Feed\Feedable;
use MrJohnMain\Nina\Interfaces\Collatoral;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Product extends Base implements Feedable, Collatoral
{
    use \MrJohnMain\Nina\Traits\Active;
    use \MrJohnMain\Nina\Traits\Feedable;
    use \MrJohnMain\Nina\Traits\Fileable;
    use \MrJohnMain\Nina\Traits\Viewable;
    use \MrJohnMain\Nina\Traits\Imageable;
    use \MrJohnMain\Nina\Traits\Orderable;
    use \MrJohnMain\Nina\Traits\Collatoral;
    use \MrJohnMain\Nina\Traits\Featurable;
    use \MrJohnMain\Nina\Traits\Contentable;
    use \MrJohnMain\Nina\Traits\Identifiable;
    use \MrJohnMain\Nina\Traits\Categorisable;
    use \MrJohnMain\Nina\Traits\Referenceable;
    use \Illuminate\Database\Eloquent\SoftDeletes;

    protected $dates = ['published_at', 'created_at', 'updated_at'];

    /**
     * Scope a query to sort by views
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopePopularity($query)
    {
        return $query->orderBy('views', 'desc');
    }

    /*
     * Attribute relationship
     */
    public function attributes() {
        return $this->hasMany(ProductAttribute::class);
    }

    /*
     * Option relationship
     */
    public function options() {
        return $this->hasMany(ProductOption::class);
    }

    /*
     * Category relationship
     */
    public function categories() {
        return $this->belongsToMany(Category::class, 'product_categories')->orderBy('name', 'asc');
    }

    /*
     * Tag relationship
     */
    public function tags() {
        return $this->belongsToMany(Tag::class, 'product_tags');
    }

    /*
     * Publish Date relationship
     */
    public function publishDates() {
        return $this->belongsToMany(PublishDate::class, 'product_publish_dates');
    }

    /*
     * Active attribute relationship
     */
    public function activeAttributes() {
        return $this->attributes()->active();
    }

    /*
     * Highlighted attribute relationship
     */
    public function highlightedAttributes() {
        return $this->activeAttributes()->select('product_attributes.*')
                        ->join('product_attribute_types', 'product_attribute_types.id', '=', 'product_attributes.product_attribute_type_id')
                        ->where('product_attribute_types.highlight', true)
                        ->with('attributeType');
    }

    /*
     * Highlighted option relationship
     */
    public function highlightedOptions() {
        return $this->activeOptions()->select('product_options.*')
                        ->join('product_option_types', 'product_option_types.id', '=', 'product_options.product_option_type_id')
                        ->where('product_option_types.highlight', true)
                        ->with('optionType');
    }

    /*
     * Active option relationship
     */
    public function activeOptions() {
        return $this->options()->active();
    }

    /*
     * Active option type relationship
     */
    public function activeOptionTypes() {
        return $this->activeOptions()->select('product_option_types.*')
                                    ->join('product_option_types', 'product_option_types.id', '=', 'product_options.product_option_type_id')
                                    ->groupBy('product_option_types.id')
                                    ->orderBy('product_option_types.name', 'asc');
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

                if($request->input('product_attribute_type_id.' . $id)) {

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
    /*
     * Get feed items
     * @return \Collection
     */
    public function feedItems() {
        return self::active()->get();
    }
}
