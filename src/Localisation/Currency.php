<?php

namespace MrJohnMain\Nina\Localisation;

/**
 * How amounts are written and counted. Each method takes a currency record, or uses the site's
 * main currency. For the currency a visitor has chosen, see Library\Prices.
 */
class Currency {

    /** Those with no smaller unit, which Stripe takes whole */
    private const WITHOUT_DECIMALS = ['BIF', 'CLP', 'DJF', 'GNF', 'JPY', 'KMF', 'KRW', 'MGA', 'PYG', 'RWF', 'VND', 'VUV', 'XAF', 'XOF', 'XPF'];

    /** Those Stripe counts differently from every other, so that the wrong amount would be charged */
    public const UNSUPPORTED = ['BHD', 'ISK', 'JOD', 'KWD', 'OMR', 'TND', 'UGX'];

    private const SYMBOLS = ['GBP' => '£', 'EUR' => '€', 'USD' => '$', 'JPY' => '¥'];

    /**
     * Format cost
     * @param float $cost The cost
     */
    public static function format(Float $cost) {
        return number_format($cost, 2);
    }

    /**
     * ISO code of the site's main currency, which costs are entered in
     * @return string
     */
    public static function code() {
        return strtoupper(config('nina.commerce.currency', 'GBP'));
    }

    /**
     * Symbol of a currency, or its code if it has none of its own
     * @param string [$code=null] ISO code, or null for the main currency
     * @return string
     */
    public static function symbol($code = null) {
        $code = $code ?: self::code();

        return self::SYMBOLS[$code] ?? $code . ' ';
    }

    /**
     * How many decimal places a currency has
     * @param \MrJohnMain\Nina\Models\Currency [$currency=null] Currency, or null for the main one
     * @return integer
     */
    public static function decimals($currency = null) {
        return in_array($currency ? $currency->code : self::code(), self::WITHOUT_DECIMALS) ? 0 : 2;
    }

    /**
     * A cost as people read it, such as £12.50
     * @param float|string $cost The cost, already in that currency
     * @param \MrJohnMain\Nina\Models\Currency [$currency=null] Currency, or null for the main one
     * @return string
     */
    public static function display($cost, $currency = null) {
        return ($currency ? $currency->symbol : self::symbol()) . number_format((float) $cost, self::decimals($currency));
    }

    /**
     * A cost in the currency's smallest unit, such as pence, so that sums are exact
     * @param float|string $cost The cost, already in that currency
     * @param \MrJohnMain\Nina\Models\Currency [$currency=null] Currency, or null for the main one
     * @return integer
     */
    public static function toMinor($cost, $currency = null) {
        return (int) round((float) $cost * 10 ** self::decimals($currency));
    }

    /**
     * A cost from the currency's smallest unit
     * @param integer $minor The amount, such as in pence
     * @param \MrJohnMain\Nina\Models\Currency [$currency=null] Currency, or null for the main one
     * @return float
     */
    public static function fromMinor($minor, $currency = null) {
        return (float) ($minor / 10 ** self::decimals($currency));
    }
}
