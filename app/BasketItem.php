<?php

namespace App;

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
