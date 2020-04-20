<?php

namespace MrJohnMain\Nina\Models;

class Currency extends Base
{
    use \MrJohnMain\Nina\Traits\Active;

    /*
     * Order relationsip
     */
    public function orders() {
        return $this->hasMany(Order::class);
    }

    /*
     * Order item relationsip
     */
    public function orderItems() {
        return $this->hasMany(OrderItem::class);
    }

    /*
     * Payment relationsip
     */
    public function payments() {
        return $this->hasMany(Payment::class);
    }
}
