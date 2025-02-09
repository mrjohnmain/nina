<?php

namespace MrJohnMain\Nina\Models;

use Stancl\Tenancy\Database\Concerns\BelongsToTenant;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class VatRate extends Base
{
    use BelongsToTenant;
    use \MrJohnMain\Nina\Traits\Active;

    /*
     * Product relationship
     */
    public function products() {
        return $this->hasMany(ProductAttribute::class);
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
