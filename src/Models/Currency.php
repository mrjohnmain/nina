<?php

namespace MrJohnMain\Nina\Models;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Currency extends Base
{
    use \MrJohnMain\Nina\Traits\Active;
    use \MrJohnMain\Nina\Traits\Editable;
    use \Illuminate\Database\Eloquent\SoftDeletes;

    /**
     * The site's main currency, which is created if it is not there yet
     * @return \MrJohnMain\Nina\Models\Currency
     */
    public static function main() {
        $code = \MrJohnMain\Nina\Localisation\Currency::code();

        return self::firstOrCreate(['code' => $code], ['name' => $code, 'symbol' => \MrJohnMain\Nina\Localisation\Currency::symbol($code), 'active' => true]);
    }

    /**
     * Check if costs are entered in this
     * @return boolean
     */
    public function getIsMainAttribute() {
        return $this->code === \MrJohnMain\Nina\Localisation\Currency::code();
    }

    /**
     * How many of this one of the main currency is worth
     * @return float
     */
    public function getRateAttribute() {
        return $this->is_main ? 1.0 : (float) $this->exchange_rate;
    }

    /**
     * Check if can delete, as the main one would only come back
     * @return boolean
     */
    public function getCanDeleteAttribute() {
        return $this->can_edit && !$this->is_main;
    }

    /*
     * Order relationship
     */
    public function orders() {
        return $this->hasMany(Order::class);
    }

    /*
     * Order item relationship
     */
    public function orderItems() {
        return $this->hasMany(OrderItem::class);
    }

    /*
     * Payment relationship
     */
    public function payments() {
        return $this->hasMany(Payment::class);
    }
}
