<?php

namespace App;

class BasketItem extends Base
{
    use \Illuminate\Database\Eloquent\SoftDeletes;

    /*
     * User relationsip
     */
    public function user() {
        return $this->belongsTo(User::class);
    }

    /*
     * Basket relationsip
     */
    public function basket() {
        return $this->belongsTo(Basket::class);
    }
}
