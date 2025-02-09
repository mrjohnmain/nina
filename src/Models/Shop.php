<?php

namespace MrJohnMain\Nina\Models;

use Stancl\Tenancy\Database\Concerns\BelongsToTenant;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Shop extends Base
{
    use BelongsToTenant;
    use \MrJohnMain\Nina\Traits\Active;
    use \MrJohnMain\Nina\Traits\Ownable;
    use \MrJohnMain\Nina\Traits\Mediable;
    use \MrJohnMain\Nina\Traits\Viewable;
    use \MrJohnMain\Nina\Traits\Contentable;
    use \MrJohnMain\Nina\Traits\Identifiable;
    use \MrJohnMain\Nina\Traits\Parameterable;
    use \MrJohnMain\Nina\Traits\Referenceable;
    use \MrJohnMain\Nina\Traits\Imageable;
    use \Illuminate\Database\Eloquent\SoftDeletes;

    protected $casts = ['created_at' => 'datetime', 'updated_at' => 'datetime'];

    /*
     * Product relationship
     */
    public function products() {
        return $this->hasMany(Product::class);
    }

    /*
     * Product option type relationship
     */
    public function productOptionTypes() {
        return $this->hasMany(ProductOptionType::class);
    }

    /*
     * Product attribute type relationship
     */
    public function productAttributeTypes() {
        return $this->hasMany(ProductAttributeType::class);
    }
}
