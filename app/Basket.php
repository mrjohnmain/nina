<?php

namespace App;

class Basket extends Base
{
    use Trt\Ownable;
    use \Illuminate\Database\Eloquent\SoftDeletes;

    /*
     * Item relationsip
     */
    public function items() {
        return $this->hasMany(BasketItem::class);
    }
}
