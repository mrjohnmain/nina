<?php

namespace MrJohnMain\Nina\Models;

class BasketItem extends Base
{
    use \Illuminate\Database\Eloquent\SoftDeletes;

    /*
     * Basket relationsip
     */
    public function basket() {
        return $this->belongsTo(Basket::class);
    }
}
