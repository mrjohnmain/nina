<?php

namespace MrJohnMain\Nina\Models;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class BasketItem extends Base
{
    use \Illuminate\Database\Eloquent\SoftDeletes;

    /*
     * Basket relationship
     */
    public function basket() {
        return $this->belongsTo(Basket::class);
    }
}
