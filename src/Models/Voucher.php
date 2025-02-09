<?php

namespace MrJohnMain\Nina\Models;

use Stancl\Tenancy\Database\Concerns\BelongsToTenant;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Voucher extends Base
{
    use BelongsToTenant;
    use \MrJohnMain\Nina\Traits\Active;

    /*
     * Order relationship
     */
    public function orders() {
        return $this->hasMany(ProductAttribute::class);
    }
}
