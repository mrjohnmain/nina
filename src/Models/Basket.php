<?php

namespace MrJohnMain\Nina\Models;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Basket extends Base
{
    use \MrJohnMain\Nina\Traits\Ownable;
    use \Illuminate\Database\Eloquent\SoftDeletes;

    /*
     * Item relationship
     */
    public function items() {
        return $this->hasMany(BasketItem::class);
    }
}
