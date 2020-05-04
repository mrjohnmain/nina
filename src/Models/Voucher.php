<?php

namespace MrJohnMain\Nina\Models;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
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
