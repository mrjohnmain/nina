<?php

namespace MrJohnMain\Nina\Models;

use MrJohnMain\Nina\Library\Prices;
use MrJohnMain\Nina\Localisation\Currency;

/**
 * Money off an order, for whoever has its code, which is its reference.
 *
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Voucher extends Base
{
    use \MrJohnMain\Nina\Traits\Parameterable;
    use \MrJohnMain\Nina\Traits\Active;
    use \MrJohnMain\Nina\Traits\Editable;
    use \Illuminate\Database\Eloquent\SoftDeletes;

    protected $casts = ['start_at' => 'datetime', 'end_at' => 'datetime', 'used_at' => 'datetime', 'percentage' => 'boolean', 'active' => 'boolean'];

    /*
     * Order relationship
     */
    public function orders() {
        return $this->hasMany(Order::class);
    }

    /**
     * Find one by what someone typed
     * @param string $code Code
     * @return \MrJohnMain\Nina\Models\Voucher|null
     */
    public static function findByCode($code) {
        return self::where('reference', strtoupper(trim($code)))->first();
    }

    /**
     * Check if it can be used today
     * @return boolean
     */
    public function getUsableAttribute() {
        return $this->active
            && (!$this->start_at || $this->start_at->isPast())
            && (!$this->end_at || $this->end_at->isFuture())
            && (!$this->max_uses || $this->uses < $this->max_uses);
    }

    /**
     * How much it takes off, which is never more than is being spent
     * @param integer $subtotal Amount in the currency's smallest unit
     * @param \MrJohnMain\Nina\Models\Currency $currency Currency
     * @return integer The same
     */
    public function discountOn($subtotal, $currency) {
        return min($subtotal, $this->percentage ? (int) round($subtotal * $this->value / 100) : Prices::convert($this->value, $currency));
    }

    /**
     * What it takes off, for people
     * @param \MrJohnMain\Nina\Models\Currency [$currency=null] Currency, or null for the main one
     * @return string
     */
    public function summary($currency = null) {
        $currency = $currency ?: \MrJohnMain\Nina\Models\Currency::main();

        return ($this->percentage ? (float) $this->value . '%' : Currency::display(Currency::fromMinor(Prices::convert($this->value, $currency), $currency), $currency)) . ' off';
    }
}
