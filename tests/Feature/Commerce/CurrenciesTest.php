<?php

namespace MrJohnMain\Nina\Tests\Feature\Commerce;

use MrJohnMain\Nina\Library\Checkout;
use MrJohnMain\Nina\Library\Prices;
use MrJohnMain\Nina\Models\Currency;
use MrJohnMain\Nina\Models\Order;
use MrJohnMain\Nina\Tests\CommerceTestCase;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * A site whose main currency is pounds, each worth €1.20.
 */
class CurrenciesTest extends CommerceTestCase
{
    private function choose(string $code): void
    {
        $this->post('/currency', ['code' => $code])->assertSessionHasNoErrors();
    }

    public function test_there_is_no_choice_with_one_currency(): void
    {
        $this->get('/basket')->assertDontSee('currency-form');
    }

    public function test_a_visitor_can_choose_another(): void
    {
        $this->currency();
        $product = $this->product();
        $this->get('/basket')->assertSee('currency-form');

        $this->from('/product/'.$product->reference)->post('/currency', ['code' => 'EUR'])->assertRedirect('/product/'.$product->reference);

        $this->get('/product/'.$product->reference)->assertSee('€15.00')->assertDontSee('£12.50');
    }

    public function test_a_script_can_change_it(): void
    {
        $this->currency();

        $this->postJson('/currency', ['code' => 'EUR'])->assertOk();
    }

    public static function unavailable(): array
    {
        return [
            'inactive' => [['active' => false]],
            'without a code' => [['code' => null]],
            'one Stripe counts differently' => [['code' => 'KWD']],
            'worth nothing' => [['exchange_rate' => 0]],
        ];
    }

    #[DataProvider('unavailable')]
    public function test_one_the_site_does_not_sell_in_is_refused(array $attributes): void
    {
        $currency = $this->currency($attributes);

        $this->post('/currency', ['code' => $currency->code ?? 'EUR'])->assertSessionHasErrors('code');
        $this->assertSame('GBP', Prices::currency()->code);
    }

    public function test_one_withdrawn_since_goes_back_to_the_main_one(): void
    {
        $currency = $this->currency();
        $this->choose('EUR');
        $currency->update(['active' => false]);
        $this->addToBasket($this->product());

        $this->get('/basket')->assertSee('£12.50');
    }

    public function test_everything_is_bought_in_it(): void
    {
        config(['nina.commerce.delivery' => ['post' => ['name' => 'Post', 'cost' => 5, 'free-from' => 100]]]);
        $this->currency();
        $this->voucher(['value' => 2, 'percentage' => false]);
        $this->choose('EUR');
        $this->addToBasket($this->product(['vat_rate_id' => $this->vatRate(20)->id]), 2);
        $this->post('/basket/voucher', ['code' => 'SALE']);

        $this->get('/basket')->assertSee('€15.00 each')->assertSee('€2.40 off')->assertSee('€27.60')->assertDontSee('£12.50');
        $this->get('/checkout')->assertSee('Post, €6.00')->assertSee('€33.60')->assertSee('You will pay in EUR');
        $this->checkout(['delivery_method' => 'post'])->assertSessionMissing('error');

        $order = Order::first();
        $sent = $this->stripe->sent('checkout/sessions')[0]['params'];
        $this->assertSame(['eur', 1500, 600, 'eur', 240], [$sent['line_items'][0]['price_data']['currency'], $sent['line_items'][0]['price_data']['unit_amount'], $sent['line_items'][1]['price_data']['unit_amount'], $this->stripe->sent('coupons')[0]['params']['currency'], $this->stripe->sent('coupons')[0]['params']['amount_off']]);
        $this->assertEquals(['EUR', 33.6, 1.2, 1.2, 1.2], [$order->currency->code, $order->cost, $order->exchange_rate, $order->items->first()->exchange_rate, $this->payment($order)->exchange_rate]);
        $this->get($order->url)->assertSee('€33.60');
    }

    public function test_free_delivery_is_worth_the_same_in_each(): void
    {
        config(['nina.commerce.delivery' => ['post' => ['name' => 'Post', 'cost' => 5, 'free-from' => 25]]]);
        $this->currency();
        $this->choose('EUR');
        $this->addToBasket($this->product(), 2);

        $this->get('/checkout')->assertSee('Post, free');
    }

    public function test_one_without_pence_is_charged_whole(): void
    {
        $this->currency(['name' => 'Yen', 'symbol' => '¥', 'code' => 'JPY', 'exchange_rate' => 190.1234]);
        $this->choose('JPY');
        $order = $this->paidOrder();

        $this->assertSame([2377, '¥4,754'], [$this->stripe->sent('checkout/sessions')[0]['params']['line_items'][0]['price_data']['unit_amount'], $order->display($order->cost)]);

        $this->admin()->assertPanelSees($page = route('admin.order.show', $order->id), ['JPY, at 190.1234 to the GBP']);
        $this->assertEquals(['4754', 1], [$this->panelField($page, 'amount')['value'], $this->panelField($page, 'amount')['step']]);
        app(Checkout::class)->refund($this->payment($order), 754);

        $this->assertSame([754, 'Partly refunded'], [$this->stripe->sent('refunds')[0]['params']['amount'], $this->payment($order)->status]);
    }

    public function test_a_refund_is_in_the_orders_currency(): void
    {
        $this->currency();
        $this->choose('EUR');
        $order = $this->paidOrder();

        $this->admin()->post(route('admin.payment.refund', $this->payment($order)->id), ['amount' => 31])->assertJsonPath('message', 'The most that can be refunded is €30.00');
        $this->assertPanelSees(route('admin.payment.index'), ['€30.00']);
    }

    public function test_a_later_rate_leaves_orders_alone(): void
    {
        $currency = $this->currency();
        $this->choose('EUR');
        $order = $this->paidOrder();
        $currency->update(['exchange_rate' => 2]);

        $this->assertEquals([30, 1.2], [$order->fresh()->cost, $order->fresh()->exchange_rate]);
    }

    public function test_an_order_keeps_a_currency_that_is_deleted(): void
    {
        $currency = $this->currency();
        $this->choose('EUR');
        $order = $this->paidOrder();

        $this->admin()->delete(route('admin.currency.destroy', $currency->id))->assertRedirect(route('admin.currency.index'));

        $this->assertSame('€30.00', $order->fresh()->display($order->cost));
    }

    public function test_the_main_currency_stays(): void
    {
        $this->admin()->delete(route('admin.currency.destroy', Currency::main()->id))->assertForbidden();
        $this->putJson(route('admin.currency.update', Currency::main()->id), ['name' => 'Pound', 'symbol' => '£', 'code' => 'USD', 'exchange_rate' => 1])->assertJsonValidationErrors(['code' => 'cannot be changed']);
    }

    public function test_the_main_currencys_own_rate_is_ignored(): void
    {
        Currency::main()->update(['exchange_rate' => 3]);

        $this->assertSame(12.5, $this->product()->priceFor());
    }

    public function test_a_currency_that_cannot_be_charged_is_refused(): void
    {
        $this->admin()->postJson(route('admin.currency.store'), ['name' => 'Dinar', 'symbol' => 'KD', 'code' => 'KWD', 'exchange_rate' => 0.4])->assertJsonValidationErrors(['code' => 'Payments cannot be taken in that currency.']);
    }

    public function test_the_doctor_notices_a_main_currency_that_cannot_be_charged(): void
    {
        config(['nina.commerce.currency' => 'ISK']);

        $this->artisan('nina:doctor')->expectsOutputToContain('Payments cannot be taken in ISK.');
    }

    public function test_listings_show_prices_in_it(): void
    {
        $this->currency();
        $this->choose('EUR');
        $this->product();

        $this->get('/product')->assertOk()->assertSee('€15.00');
    }
}
