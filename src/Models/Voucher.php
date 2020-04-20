<?php

namespace MrJohnMain\Nina\Models;

class Voucher extends Base
{
    use \MrJohnMain\Nina\Traits\Active;

    /*
     * Order relationsip
     */
    public function orders() {
        return $this->hasMany(ProductAttribute::class);
    }
}
