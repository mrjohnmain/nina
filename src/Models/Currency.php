<?php

namespace MrJohnMain\Nina\Models;
use Stancl\Tenancy\Database\Concerns\BelongsToTenant;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Currency extends Base
{
    use BelongsToTenant;
    use \MrJohnMain\Nina\Traits\Active;

    /*
     * Order relationship
     */
    public function orders() {
        return $this->hasMany(Order::class);
    }

    /*
     * Order item relationship
     */
    public function orderItems() {
        return $this->hasMany(OrderItem::class);
    }

    /*
     * Payment relationship
     */
    public function payments() {
        return $this->hasMany(Payment::class);
    }
}
