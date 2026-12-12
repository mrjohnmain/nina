<?php

namespace MrJohnMain\Nina\Models;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class VatRate extends Base
{
    use \MrJohnMain\Nina\Traits\Active;
    use \MrJohnMain\Nina\Traits\Editable;

    /*
     * Product relationship
     */
    public function products() {
        return $this->hasMany(Product::class);
    }

    /*
     * Order item relationship
     */
    public function orderItems() {
        return $this->hasMany(OrderItem::class);
    }

    /*
     * Basket item relationship
     */
    public function basketItems() {
        return $this->hasMany(BasketItem::class);
    }
}
