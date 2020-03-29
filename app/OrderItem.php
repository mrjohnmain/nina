<?php

namespace App;

class OrderItem extends Base
{
    use \Illuminate\Database\Eloquent\SoftDeletes;

    /*
     * Order relationsip
     */
    public function order() {
        return $this->belongsTo(Order::class);
    }

    /*
     * Currency relationsip
     */
    public function currency() {
        return $this->belongsTo(Currency::class);
    }
}
