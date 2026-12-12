<?php

namespace MrJohnMain\Nina\Tests\Feature\Commerce;

use MrJohnMain\Nina\Library\OrderTotals;
use MrJohnMain\Nina\Localisation\Currency;
use MrJohnMain\Nina\Models\Currency as CurrencyModel;
use MrJohnMain\Nina\Models\Voucher;
use MrJohnMain\Nina\Tests\CommerceTestCase;

class OrderTotalsTest extends CommerceTestCase
{
    private function items(array ...$lines): array
    {
        return array_map(fn ($line, $index) => (object) ['id' => $index, 'price' => $line[0], 'quantity' => $line[1], 'rate' => $line[2] ?? 0.0], $lines, array_keys($lines));
    }

    private function percentOff(float $value): Voucher
    {
        return new Voucher(['value' => $value, 'percentage' => true]);
    }

    public function test_lines_are_added_up(): void
    {
        $this->assertSame(3100, (new OrderTotals($this->items([12.50, 2], [6.00, 1])))->total);
    }

    public function test_pence_do_not_drift(): void
    {
        $this->assertSame(30, (new OrderTotals($this->items([0.1, 1], [0.2, 1])))->total);
    }

    public function test_vat_is_found_within_the_price(): void
    {
        $this->assertSame(200, (new OrderTotals($this->items([12, 1, 20.0])))->vat);
    }

    public function test_each_line_uses_its_own_rate_of_vat(): void
    {
        $this->assertSame([200, 0, 100], array_column((new OrderTotals($this->items([12, 1, 20.0], [5, 1], [21, 1, 5.0])))->lines, 'vat'));
    }

    public function test_the_discount_shared_between_lines_is_exactly_the_discount(): void
    {
        $totals = new OrderTotals($this->items([3.33, 1], [3.33, 1], [3.33, 1]), $this->percentOff(10));

        $this->assertSame([100, 100], [$totals->discount, array_sum(array_column($totals->lines, 'discount'))]);
    }

    public function test_vat_is_only_due_on_what_is_paid(): void
    {
        $this->assertSame(100, (new OrderTotals($this->items([12, 1, 20.0]), $this->percentOff(50)))->vat);
    }

    public function test_an_empty_basket_comes_to_nothing(): void
    {
        $this->assertSame(0, (new OrderTotals([], $this->percentOff(10)))->total);
    }

    public function test_delivery_is_added_with_its_vat(): void
    {
        config(['nina.commerce.delivery-vat' => 20]);
        $totals = new OrderTotals($this->items([10, 1]), null, ['name' => 'Post', 'cost' => 6]);

        $this->assertSame([600, 1600, 100], [$totals->delivery, $totals->total, $totals->vat]);
    }

    public function test_delivery_can_be_free_from_an_amount(): void
    {
        $method = ['name' => 'Post', 'cost' => 6, 'free-from' => 50];

        $this->assertSame([600, 0], [
            (new OrderTotals($this->items([49.99, 1]), null, $method))->delivery,
            (new OrderTotals($this->items([50, 1]), null, $method))->delivery,
        ]);
    }

    public function test_free_delivery_counts_what_is_paid_after_the_discount(): void
    {
        $this->assertSame(600, (new OrderTotals($this->items([50, 1]), $this->percentOff(10), ['name' => 'Post', 'cost' => 6, 'free-from' => 50]))->delivery);
    }

    public function test_costs_entered_without_vat_are_sold_with_it(): void
    {
        config(['nina.commerce.prices-include-vat' => false]);

        $this->assertSame(12.0, $this->product(['cost' => 10, 'vat_rate_id' => $this->vatRate(20)->id])->priceFor());
    }

    public function test_an_option_can_have_its_own_price(): void
    {
        $product = $this->product();

        $this->assertSame([15.0, 12.5], [$product->priceFor([$this->option($product, ['cost' => 15])]), $product->priceFor([$this->option($product, [], 'Small')])]);
    }

    public function test_currencies_without_pence_are_whole(): void
    {
        config(['nina.commerce.currency' => 'jpy']);

        $this->assertSame([1200, '¥1,200', 1200.0], [Currency::toMinor(1200), Currency::display(1200), (float) Currency::fromMinor(1200)]);
    }

    public function test_a_currency_with_no_symbol_uses_its_code(): void
    {
        $this->assertSame('CHF 5.00', Currency::display(5, new CurrencyModel(['code' => 'CHF', 'symbol' => Currency::symbol('CHF')])));
    }

    public function test_the_selling_currency_is_created_once(): void
    {
        $this->assertSame(CurrencyModel::main()->id, CurrencyModel::main()->id);
        $this->assertSame(['GBP', '£'], [CurrencyModel::main()->code, CurrencyModel::main()->symbol]);
    }
}
