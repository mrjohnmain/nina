<?php

namespace MrJohnMain\Nina\Library;

use MrJohnMain\Nina\Localisation\Currency;

/**
 * What a basket comes to in the visitor's currency. Everything is in its smallest unit, such as
 * pence, and includes VAT, so that the lines, less the discount, plus delivery are always exactly
 * the total. A site can bind its own class in place of this one.
 *
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class OrderTotals {

    public int $subtotal = 0;
    public int $discount = 0;
    public int $delivery = 0;
    public int $vat = 0;
    public int $total = 0;

    /** Each line's unit, gross, discount and vat, by basket item ID */
    public array $lines = [];

    /** @var \MrJohnMain\Nina\Models\Currency */
    public $currency;

    /** What is being bought, for a site whose delivery depends on it */
    protected $items;

    /**
     * @param iterable $items Basket items
     * @param \MrJohnMain\Nina\Models\Voucher [$voucher=null] Voucher
     * @param array [$delivery=null] One of the methods in nina.commerce.delivery
     */
    public function __construct($items, $voucher = null, ?array $delivery = null) {
        $this->currency = Prices::currency();
        $this->items = collect($items);

        foreach($this->items as $item) {
            $unit = Currency::toMinor($item->price, $this->currency);

            $this->lines[$item->id] = ['unit' => $unit, 'gross' => $unit * $item->quantity, 'rate' => $item->rate];
            $this->subtotal += $unit * $item->quantity;
        }

        $this->discount = $voucher ? $voucher->discountOn($this->subtotal, $this->currency) : 0;
        $running = 0;
        $shared = 0;

        // Sharing out a running total, rather than rounding each line, gives away exactly the discount
        foreach($this->lines as &$line) {
            $running += $line['gross'];
            $line['discount'] = $this->subtotal ? (int) round($this->discount * $running / $this->subtotal) - $shared : 0;
            $line['vat'] = $this->vatWithin($line['gross'] - $line['discount'], $line['rate']);
            $shared += $line['discount'];
            $this->vat += $line['vat'];
        }

        unset($line);

        if($delivery) {
            $this->delivery = $this->deliveryCost($delivery, $this->subtotal - $this->discount);
            $this->vat += $this->vatWithin($this->delivery, config('nina.commerce.delivery-vat'));
        }

        $this->total = $this->subtotal - $this->discount + $this->delivery;
    }

    /**
     * A cost with VAT, if it was entered without
     * @param float|string $cost Cost in the main currency
     * @param float|string $rate Percentage of VAT
     * @return float The same
     */
    public static function withVat($cost, $rate) {
        return (float) $cost * (config('nina.commerce.prices-include-vat') ? 1 : (100 + $rate) / 100);
    }

    protected function vatWithin($gross, $rate) {
        return (int) round($gross * $rate / (100 + $rate));
    }

    protected function deliveryCost(array $method, $spent) {
        if(isset($method['free-from']) && $spent >= Prices::convert($method['free-from'], $this->currency)) {
            return 0;
        }

        return Prices::convert(self::withVat($method['cost'] ?? 0, config('nina.commerce.delivery-vat')), $this->currency);
    }
}
