<?php

namespace MrJohnMain\Nina\Models;

use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use MrJohnMain\Nina\Interfaces\Collateral;
use MrJohnMain\Nina\Observers\CollateralObserver;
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
#[ObservedBy([CollateralObserver::class])]
#[ObservedBy([FileableObserver::class])]
#[ObservedBy([PurchasableObserver::class])]
#[ObservedBy([ImageableObserver::class])]
#[ObservedBy([IdentifiableObserver::class])]
#[ObservedBy([ProductObserver::class])]
class Product extends Base implements Feedable, Collateral
{
    use \MrJohnMain\Nina\Traits\Active;
    use \MrJohnMain\Nina\Traits\Ownable;
    use \MrJohnMain\Nina\Traits\Feedable;
    use \MrJohnMain\Nina\Traits\Fileable;
    use \MrJohnMain\Nina\Traits\Viewable;
    use \MrJohnMain\Nina\Traits\Mediable;
    use \MrJohnMain\Nina\Traits\Imageable;
    use \MrJohnMain\Nina\Traits\Orderable;
    use \MrJohnMain\Nina\Traits\Collateral;
    use \MrJohnMain\Nina\Traits\Featurable;
    use \MrJohnMain\Nina\Traits\Contentable;
    use \MrJohnMain\Nina\Traits\Purchasable;
    use \MrJohnMain\Nina\Traits\Identifiable;
    use \MrJohnMain\Nina\Traits\Categorisable;
    use \MrJohnMain\Nina\Traits\Parameterable;
    use \MrJohnMain\Nina\Traits\Referenceable;
    use \Illuminate\Database\Eloquent\SoftDeletes;

    /** How many combinations fit on one form */
    public const MOST_COMBINATIONS = 200;

    protected $casts = ['combination_stock' => 'boolean', 'published_at' => 'datetime', 'created_at' => 'datetime', 'updated_at' => 'datetime'];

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
     * Combination relationship, for a product that counts stock by them
     */
    public function combinations() {
        return $this->hasMany(ProductCombination::class);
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

    /*
     * VAT rate relationship
     */
    public function vatRate() {
        return $this->belongsTo(VatRate::class);
    }

    /**
     * Percentage of VAT
     * @return float
     */
    public function getVatPercentageAttribute() {
        return (float) $this->vatRate?->value;
    }

    /**
     * What each of its options can be, one of which has to be chosen from each type
     * @return \Illuminate\Support\Collection Options by type ID, in order of the type's name
     */
    public function optionGroups() {
        $options = $this->relationLoaded('options') ? $this->options : $this->activeOptions()->with('optionType', 'value')->get();

        return $options->filter(fn($option) => $option->is_available)
                    ->sortBy(fn($option) => $option->optionType->name)
                    ->groupBy('product_option_type_id');
    }

    /**
     * Cost in the main currency, as entered. An option with a cost of its own changes the price by
     * how far that is from the product's, so that several can be added together
     * @param iterable $options Options
     * @return float
     */
    public function costWith($options = []) {
        return (float) $this->cost + collect($options)->sum(fn($option) => $option->difference($this));
    }

    /**
     * Price including VAT, in the visitor's currency
     * @param iterable $options Options
     * @return float
     */
    public function priceFor($options = []) {
        $currency = \MrJohnMain\Nina\Library\Prices::currency();
        $cost = \MrJohnMain\Nina\Library\OrderTotals::withVat($this->costWith($options), $this->vat_percentage);

        return \MrJohnMain\Nina\Localisation\Currency::fromMinor(\MrJohnMain\Nina\Library\Prices::convert($cost, $currency), $currency);
    }

    /**
     * The least and most it can cost, which are the same if its options make no difference
     * @param \Illuminate\Support\Collection [$groups=null] From optionGroups(), if already known
     * @return array
     */
    public function priceRange($groups = null) {
        $groups = $groups ?? $this->optionGroups();
        $choose = fn($method) => $this->priceFor($groups->map(fn($options) => $options->$method(fn($option) => $option->difference($this))->first()));

        return [$choose('sortBy'), $choose('sortByDesc')];
    }

    /**
     * Check if these options have a stock between them, rather than one each. A single kind of
     * option needs no combining
     * @param \Illuminate\Support\Collection $options One option of each type, or the types themselves
     * @return boolean
     */
    public function combines($options) {
        return $this->combination_stock && $options->count() > 1;
    }

    /**
     * The combination of these options, if it has been given any stock
     * @param iterable $options One option of each type
     * @return \MrJohnMain\Nina\Models\ProductCombination|null
     */
    public function combinationOf($options) {
        return $this->combinations()->where('options', ProductCombination::key($options))->first();
    }

    /**
     * How many are left. Options have their own stock, apart from the product's, so the one with
     * least decides, unless the product counts each combination of them
     * @param iterable $options One option of each type
     * @return integer|null Null if stock is not being tracked
     */
    public function stockFor($options = []) {
        if(!config('nina.commerce.track-stock')) {
            return null;
        }

        $options = collect($options);

        return max(0, (int) match(true) {
            $options->isEmpty() => $this->quantity,
            $this->combines($options) => $this->combinationOf($options)?->quantity,
            default => $options->min('quantity'),
        });
    }

    /**
     * The options that can be bought together, for a product that counts each combination
     * @param \Illuminate\Support\Collection $groups From optionGroups()
     * @return \Illuminate\Support\Collection|null Lists of option IDs, or null if any can be
     */
    public function combinationsInStock($groups) {
        if(!config('nina.commerce.track-stock') || !$this->combines($groups)) {
            return null;
        }

        $available = $groups->flatten()->pluck('id');

        return $this->combinations()->where('quantity', '>', 0)->get()->pluck('option_ids')
                    ->filter(fn($ids) => count($ids) === $groups->count() && $available->intersect($ids)->count() === count($ids))
                    ->values();
    }

    /**
     * The options that are sold out whatever they are chosen with
     * @param \Illuminate\Support\Collection $groups From optionGroups()
     * @param \Illuminate\Support\Collection [$combinations=null] From combinationsInStock()
     * @return \Illuminate\Support\Collection Option IDs
     */
    public function optionsSoldOut($groups, $combinations = null) {
        return $groups->flatten()
                    ->filter(fn($option) => $combinations ? !$combinations->flatten()->contains($option->id) : $this->stockFor([$option]) === 0)
                    ->pluck('id')->values();
    }

    /**
     * Every combination of its options, with how many there are, for the admin form
     * @return \Illuminate\Support\Collection|null Null if there is nothing to combine, or too much to show
     */
    public function combinationList() {
        $groups = $this->optionGroups()->values();
        $total = $groups->reduce(fn($total, $options) => $total * $options->count(), 1);

        if($groups->count() < 2 || $total > self::MOST_COMBINATIONS) {
            return null;
        }

        $quantities = ($this->relationLoaded('combinations') ? $this->combinations : $this->combinations()->get())->pluck('quantity', 'options');

        return $groups->shift()->crossJoin(...$groups)->map(fn($options) => [
            'key' => $key = ProductCombination::key($options),
            'name' => collect($options)->pluck('value.name')->implode(', '),
            'quantity' => $quantities[$key] ?? 0,
        ]);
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
     * @return void
     */
    public function relate($product) {
        $this->relatedOne()->attach($product);
        $this->relatedTwo()->attach($product);
    }

    /**
     * Unrelate product
     * @param \MrJohnMain\Nina\Models\Product $product Product
     * @return void
     */
    public function unrelate($product) {
        $this->relatedOne()->detach($product);
        $this->relatedTwo()->detach($product);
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
                        $attribute = $this->attributes()->find($id);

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
                            $option = $this->options()->find($id);

                        if(!$option)
                            $option = new ProductOption();

                        $option->product_option_type_value_id = $product_option_type_value->id;
                        $option->product_option_type_id = $product_option_type_value->product_option_type_id;
                        $option->content = $request->input('product_option_content.' . $id);
                        // Only asked for by a site with the commerce component
                        $option->quantity = $this->changedQuantity($request, 'product_option_quantity', $id) ?? $option->quantity ?? 0;
                        $option->cost = $request->input('product_option_cost.' . $id) ?? $option->cost ?? 0;
                        $option->active = $request->input('product_option_active.' . $id) ?: false;

                        $option = $this->options()->save($option);
                        $option->form_id = $id;
                        $option->saveImages($request);
                    }
                }
            }
        }
    }

    /*
     * Save combinations. They are only ever changed, as an order can need to give its stock back
     * @param \Request $request Request
     */
    public function saveCombinations($request) {
        if(!is_array($request->product_combination_quantity)) {
            return;
        }

        foreach($this->combinationList() ?? [] as $combination) {
            $quantity = $this->changedQuantity($request, 'product_combination_quantity', $combination['key']);

            if($quantity !== null) {
                $this->combinations()->updateOrCreate(['options' => $combination['key']], ['quantity' => $quantity]);
            }
        }
    }

    /*
     * A quantity from a form, unless it is what the form started with. Some could have been sold
     * since it was opened, and saving something else must not put them back
     * @return integer|string|null
     */
    protected function changedQuantity($request, $field, $id) {
        $quantity = $request->input($field . '.' . $id);

        return $quantity === $request->input($field . '_was.' . $id) ? null : $quantity;
    }
}
