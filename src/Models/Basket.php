<?php

namespace MrJohnMain\Nina\Models;

class Basket extends Base
{
    use \MrJohnMain\Nina\Traits\Ownable;
    use \Illuminate\Database\Eloquent\SoftDeletes;

    /*
     * Item relationsip
     */
    public function items() {
        return $this->hasMany(BasketItem::class);
    }
}
