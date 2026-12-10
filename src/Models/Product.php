<?php

namespace MrJohnMain\Nina\Models;

use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use MrJohnMain\Nina\Interfaces\Collatoral;
use MrJohnMain\Nina\Observers\CollatoralObserver;
use MrJohnMain\Nina\Observers\FileableObserver;
use MrJohnMain\Nina\Observers\PurchasableObserver;
use MrJohnMain\Nina\Observers\ImageableObserver;
use MrJohnMain\Nina\Observers\IdentifiableObserver;
use MrJohnMain\Nina\Observers\ProductObserver;
use Spatie\Feed\Feedable;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
#[ObservedBy([\MrJohnMain\Nina\Observers\CategorisableObserver::class])]
#[ObservedBy([\MrJohnMain\Nina\Observers\TaggableObserver::class])]
#[ObservedBy([CollatoralObserver::class])]
#[ObservedBy([FileableObserver::class])]
#[ObservedBy([PurchasableObserver::class])]
#[ObservedBy([ImageableObserver::class])]
#[ObservedBy([IdentifiableObserver::class])]
#[ObservedBy([ProductObserver::class])]
class Product extends Base implements Feedable, Collatoral
{
    use \MrJohnMain\Nina\Traits\Active;
    use \MrJohnMain\Nina\Traits\Ownable;
    use \MrJohnMain\Nina\Traits\Feedable;
    use \MrJohnMain\Nina\Traits\Fileable;
    use \MrJohnMain\Nina\Traits\Viewable;
    use \MrJohnMain\Nina\Traits\Mediable;
    use \MrJohnMain\Nina\Traits\Imageable;
    use \MrJohnMain\Nina\Traits\Orderable;
    use \MrJohnMain\Nina\Traits\Collatoral;
    use \MrJohnMain\Nina\Traits\Featurable;
    use \MrJohnMain\Nina\Traits\Contentable;
    use \MrJohnMain\Nina\Traits\Purchasable;
    use \MrJohnMain\Nina\Traits\Identifiable;
    use \MrJohnMain\Nina\Traits\Categorisable;
    use \MrJohnMain\Nina\Traits\Parameterable;
    use \MrJohnMain\Nina\Traits\Referenceable;
    use \Illuminate\Database\Eloquent\SoftDeletes;

    protected $casts = ['published_at' => 'datetime', 'created_at' => 'datetime', 'updated_at' => 'datetime'];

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
     * Shop relationship
     */
    public function shop() {
        return $this->belongsTo(Shop::class);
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

    /**
     * Related products one way
     */
    public function relatedOne() {
        return $this->belongsToMany(self::class, 'product_related', 'product_one_id', 'product_two_id');
    }

    /**
     * Related products other way
     */
    public function relatedTwo() {
        return $this->belongsToMany(self::class, 'product_related', 'product_two_id', 'product_one_id');
    }

    /**
     * Related products
     */
    public function related() {
        return $this->relatedOne();
    }

    /**
     * Visible related products
     * @return \Collection
     */
    public function visibleRelated() {
        return $this->related->filter(function($product) {
            return $product->is_visible;
        });
    }

    /**
     * Relate product
     * @param \App\MrJohnMain\Nina\Models\Product $product Product
     * @return boolean
     */
    public function relate($product) {
        return ($this->relatedOne()->attach($product) && $this->relatedTwo()->attach($product));
    }

    /**
     * Unrelate product
     * @param \MrJohnMain\Nina\Models\Product $product Product
     * @return boolean
     */
    public function unrelate($product) {
        return ($this->relatedOne()->detach($product) && $this->relatedTwo()->detach($product));
    }

    /**
     * Save related products
     * @param \MrJohnMain\Nina\Models\Product $product Product
     * @return boolean
     */
    public function saveRelated($request) {

        // The edit form always submits this, so anything else saving a product leaves them alone
        if(!is_array($request->related_product_id)) {
            return;
        }

        $request_related_product_ids = array_filter($request->related_product_id);

        $this->relatedOne()->sync($request_related_product_ids);
        $this->relatedTwo()->sync($request_related_product_ids);    
    }

    /**
     * Check if related
     * @param \App\Model\Product $product Product
     * @return boolean
     */
    public function isRelated($product) {
        return $this->related()->where('products.id', $product->id)->count() > 0;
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
}
