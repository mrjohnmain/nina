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
     * Currency relationship
     */
    public function currency() {
        return $this->belongsTo(Currency::class);
    }
}
