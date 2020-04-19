<?php

namespace App;

class Voucher extends Base
{
    use \App\Trt\Active;

    /*
     * Order relationsip
     */
    public function orders() {
        return $this->hasMany(ProductAttribute::class);
    }
}
