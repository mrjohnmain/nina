<?php

namespace MrJohnMain\Nina\Library;

use MrJohnMain\Nina\Localisation\Currency;
use MrJohnMain\Nina\Models\Currency as CurrencyModel;

/**
 * Prices in the currency the visitor has chosen. Costs are entered in the site's main currency,
 * and converted at the rate on the currency's record.
 *
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Prices {

    protected const SESSION_KEY = 'nina.currency';

    /**
     * The currency the visitor has chosen, or the site's main one
     * @return \MrJohnMain\Nina\Models\Currency
     */
    public static function currency() {
        $code = (request()->hasSession() ? session(self::SESSION_KEY) : null) ?: Currency::code();
        $attribute = self::SESSION_KEY . '.' . $code;

        // Every price on a page needs this, so it is only looked up once for each request
        if(!request()->attributes->has($attribute)) {
            request()->attributes->set($attribute, self::available()->firstWhere('code', $code) ?: CurrencyModel::main());
        }

        return request()->attributes->get($attribute);
    }

    /**
     * The currencies a visitor can choose from, starting with the main one
     * @return \Illuminate\Support\Collection
     */
    public static function available() {
        $others = CurrencyModel::active()
                    ->whereNotNull('code')
                    ->whereNotIn('code', array_merge([Currency::code()], Currency::UNSUPPORTED))
                    ->where('exchange_rate', '>', 0)
                    ->orderBy('name')
                    ->get();

        return collect([CurrencyModel::main()])->concat($others);
    }

    /**
     * Change the visitor's currency
     * @param string $code ISO code
     * @return boolean Whether it is one they can choose
     */
    public static function choose($code) {
        if(!self::available()->contains('code', $code)) {
            return false;
        }

        session([self::SESSION_KEY => $code]);

        return true;
    }

    /**
     * What a cost in the main currency comes to in another
     * @param float|string $cost Cost in the main currency
     * @param \MrJohnMain\Nina\Models\Currency [$currency=null] Currency, or null for the visitor's
     * @return integer In that currency's smallest unit
     */
    public static function convert($cost, $currency = null) {
        $currency = $currency ?: self::currency();

        return Currency::toMinor((float) $cost * $currency->rate, $currency);
    }

    /**
     * A price as the visitor reads it
     * @param float|string $price Price, already in their currency
     * @return string
     */
    public static function display($price) {
        return Currency::display($price, self::currency());
    }

    /**
     * The same, from their currency's smallest unit
     * @param integer $minor Amount, such as in pence
     * @return string
     */
    public static function displayMinor($minor) {
        return self::display(Currency::fromMinor($minor, self::currency()));
    }
}
