<?php

namespace MrJohnMain\Nina\Models;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class ProductOptionType extends Base
{
    use \MrJohnMain\Nina\Traits\Active;
    use \MrJohnMain\Nina\Traits\Orderable;
    use \MrJohnMain\Nina\Traits\Highlightable;
    use \Illuminate\Database\Eloquent\SoftDeletes;

    /*
     * Product option relationship
     */
    public function options() {
        return $this->hasMany(ProductOption::class);
    }

    /*
     * Product option type value relationship
     */
    public function values() {
        return $this->hasMany(ProductOptionTypeValue::class);
    }
}
