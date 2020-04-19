<?php

namespace App;

class Currency extends Base
{
    use \App\Trt\Active;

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
