<?php

namespace App;

class Voucher extends Base
{
    /*
     * Order relationsip
     */
    public function orders() {
        return $this->hasMany(ProductAttribute::class);
    }
}
