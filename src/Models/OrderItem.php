<?php

namespace MrJohnMain\Nina\Models;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class OrderItem extends Base
{
    use \Illuminate\Database\Eloquent\SoftDeletes;

    /*
     * Order relationship
     */
    public function order() {
        return $this->belongsTo(Order::class);
    }

    /*
     * Product relationship, which is kept after the product is deleted
     */
    public function product() {
        return $this->belongsTo(Product::class)->withTrashed();
    }

    /*
     * Option relationship, which is also kept after they are deleted
     */
    public function options() {
        return $this->belongsToMany(ProductOption::class, 'order_item_options')->withTrashed();
    }

    /*
     * Combination relationship, if that is where its stock came from
     */
    public function combination() {
        return $this->belongsTo(ProductCombination::class, 'product_combination_id');
    }

    /*
     * Shop relationship, for where it was sold
     */
    public function shop() {
        return $this->belongsTo(Shop::class)->withTrashed();
    }

    /*
     * Currency relationship
     */
    public function currency() {
        return $this->belongsTo(Currency::class)->withTrashed();
    }
}
