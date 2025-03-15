<?php

namespace MrJohnMain\Nina\Models;

use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use MrJohnMain\Nina\Observers\BasketObserver;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
#[ObservedBy([BasketObserver::class])]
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

    /*
     * Check if authorised
     * @return boolean
     */
    public function getAuthorisedAttribute() {
        return \Auth::check() && ($this->isMine() || \Auth::user()->isAdmin());
    }
}
