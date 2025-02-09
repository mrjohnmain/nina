<?php

namespace MrJohnMain\Nina\Models;

use MrJohnMain\Nina\Observers\BasketObserver;
use Stancl\Tenancy\Database\Concerns\BelongsToTenant;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
#[ObservedBy([BasketObserver::class])]
class Basket extends Base
{
    use BelongsToTenant;
    use \MrJohnMain\Nina\Traits\Ownable;
    use \Illuminate\Database\Eloquent\SoftDeletes;

    /*
     * Item relationship
     */
    public function items() {
        return $this->hasMany(BasketItem::class);
    }

    /*
     * Check if authorised
     * @return boolean
     */
    public function getAuthorisedAttribute() {
        return \Auth::check() && ($this->isMine() || \Auth::user()->isAdmin());
    }
}
