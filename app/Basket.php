<?php

namespace App;

class Basket extends Base
{
    use Trt\Ownable;
    use \Illuminate\Database\Eloquent\SoftDeletes;

    /*
     * User relationsip
     */
    public function user() {
        return $this->belongsTo(User::class);
    }

    /*
     * Item relationsip
     */
    public function items() {
        return $this->hasMany(BasketItem::class);
    }
}
