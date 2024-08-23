<?php

namespace MrJohnMain\Nina\Models;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class ProductAttributeType extends Base
{
    use \MrJohnMain\Nina\Traits\Active;
    use \MrJohnMain\Nina\Traits\Orderable;
    use \MrJohnMain\Nina\Traits\Highlightable;
    use \Illuminate\Database\Eloquent\SoftDeletes;

    /*
     * Shop relationship
     */
    public function shop() {
        return $this->belongsTo(Shop::class);
    }

    /*
     * Product attribute relationship
     */
    public function attributes() {
        return $this->hasMany(ProductAttribute::class);
    }

    /*
     * Product attribute value relationship
     */
    public function values() {
        return $this->hasMany(ProductAttributeTypeValue::class);
    }
}
