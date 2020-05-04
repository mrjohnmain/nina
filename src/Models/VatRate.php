<?php

namespace MrJohnMain\Nina\Models;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class VatRate extends Base
{
    use \MrJohnMain\Nina\Traits\Active;

    /*
     * Product relationsip
     */
    public function products() {
        return $this->hasMany(ProductAttribute::class);
    }

    /*
     * Order item relationsip
     */
    public function orderItems() {
        return $this->hasMany(OrderItem::class);
    }

    /*
     * Basket item relationsip
     */
    public function basketItems() {
        return $this->hasMany(BasketItem::class);
    }
}
