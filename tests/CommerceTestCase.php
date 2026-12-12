<?php

namespace MrJohnMain\Nina\Tests;

use Illuminate\Support\Facades\Notification;
use Illuminate\Testing\TestResponse;
use Laravel\Cashier\Cashier;
use Laravel\Cashier\CashierServiceProvider;
use MrJohnMain\Nina\Library\Checkout;
use MrJohnMain\Nina\Models\Basket;
use MrJohnMain\Nina\Models\Currency;
use MrJohnMain\Nina\Models\Order;
use MrJohnMain\Nina\Models\Payment;
use MrJohnMain\Nina\Models\Product;
use MrJohnMain\Nina\Models\ProductOption;
use MrJohnMain\Nina\Models\ProductOptionType;
use MrJohnMain\Nina\Models\VatRate;
use MrJohnMain\Nina\Models\Voucher;
use MrJohnMain\Nina\Tests\Support\FakeStripe;
use Stripe\ApiRequestor;

/**
 * A site that sells things, with a pretend Stripe.
 */
abstract class CommerceTestCase extends FeatureTestCase
{
    protected const ADMIN_LEVEL = 2;

    private const WEBHOOK_SECRET = 'whsec_test';

    protected FakeStripe $stripe;

    protected function getPackageProviders($app): array
    {
        return array_merge([CashierServiceProvider::class], parent::getPackageProviders($app));
    }

    protected function getEnvironmentSetUp($app): void
    {
        parent::getEnvironmentSetUp($app);

        // Laravel reads this from composer.json for its mail components, and the pretend site has none
        (fn () => $this->namespace = 'App\\')->call($app);

        // Static, so another test's site without payments would otherwise turn these off here
        Cashier::$registersRoutes = true;

        $app['config']->set('cashier.secret', 'sk_test');
        $app['config']->set('cashier.webhook.secret', self::WEBHOOK_SECRET);
        $app['config']->set('cashier.webhook.tolerance', 300);
        $app['config']->set('cashier.path', 'stripe');
    }

    protected function setUp(): void
    {
        parent::setUp();

        Notification::fake();
        ApiRequestor::setHttpClient($this->stripe = new FakeStripe());
    }

    protected function tearDown(): void
    {
        ApiRequestor::setHttpClient(null);

        parent::tearDown();
    }

    protected function vatRate(float $value): VatRate
    {
        return VatRate::create(['name' => $value.'%', 'value' => $value, 'active' => true]);
    }

    protected function product(array $attributes = []): Product
    {
        return Product::create(array_merge(['name' => 'Scarf', 'reference' => uniqid('product'), 'cost' => 12.50, 'quantity' => 10, 'active' => true], $attributes))->refresh();
    }

    protected function option(Product $product, array $attributes = [], string $value = 'Large', string $type = 'Size'): ProductOption
    {
        $type = ProductOptionType::firstOrCreate(['reference' => strtolower($type)], ['name' => $type, 'active' => true]);
        $value = $type->values()->create(['name' => $value, 'reference' => strtolower($value), 'active' => true]);

        return $product->options()->create(array_merge(['product_option_type_id' => $type->id, 'product_option_type_value_id' => $value->id, 'quantity' => 5, 'cost' => 0, 'active' => true], $attributes))->refresh();
    }

    protected function currency(array $attributes = []): Currency
    {
        return Currency::create(array_merge(['name' => 'Euro', 'symbol' => '€', 'code' => 'EUR', 'exchange_rate' => 1.2, 'active' => true], $attributes))->refresh();
    }

    protected function voucher(array $attributes = []): Voucher
    {
        return Voucher::create(array_merge(['name' => 'Sale', 'reference' => 'SALE', 'value' => 10, 'percentage' => true, 'active' => true], $attributes))->refresh();
    }

    protected function details(array $changes = []): array
    {
        return array_merge([
            'name' => 'Sam Buyer',
            'email' => 'sam@example.invalid',
            'telephone_mobile' => ['billing' => '07700 900000'],
            'use_address_billing' => 1,
            'line_1' => ['billing' => '1 High Street'],
            'line_2' => ['billing' => null],
            'town' => ['billing' => 'Banff'],
            'county' => ['billing' => null],
            'postcode' => ['billing' => 'AB45 1AA'],
            'country' => ['billing' => 'GB'],
        ], $changes);
    }

    protected function addToBasket(Product $product, int $quantity = 1, ProductOption ...$options): TestResponse
    {
        return $this->post('/basket/item', ['product_id' => $product->id, 'options' => array_column($options, 'id', 'product_option_type_id'), 'quantity' => $quantity]);
    }

    protected function checkout(array $changes = []): TestResponse
    {
        return $this->post('/checkout', $this->details($changes));
    }

    /** An order on its way through Stripe's page. */
    protected function placedOrder(?Product $product = null, int $quantity = 2): Order
    {
        $this->addToBasket($product ?? $this->product(), $quantity)->assertSessionMissing('error');
        $this->checkout()->assertSessionHasNoErrors()->assertSessionMissing('error');

        return Order::latest('id')->first();
    }

    protected function paidOrder(?Product $product = null, int $quantity = 2): Order
    {
        $order = $this->placedOrder($product, $quantity);
        $this->stripe->pay($this->payment($order)->provider_session);
        app(Checkout::class)->sync($order);

        return $order->refresh();
    }

    protected function payment(Order $order): Payment
    {
        return $order->payments()->firstOrFail();
    }

    protected function basket(): ?Basket
    {
        return Basket::latest('id')->first();
    }

    protected function admin(): static
    {
        return $this->actingAs($this->user(['level' => self::ADMIN_LEVEL]));
    }

    protected function webhook(string $type, array $object, ?string $secret = self::WEBHOOK_SECRET): TestResponse
    {
        $body = json_encode(['id' => 'evt_test', 'type' => $type, 'data' => ['object' => $object]]);
        $signature = 't='.time().',v1='.hash_hmac('sha256', time().'.'.$body, (string) $secret);

        return $this->call('POST', '/stripe/webhook', [], [], [], ['HTTP_STRIPE_SIGNATURE' => $signature, 'CONTENT_TYPE' => 'application/json'], $body);
    }
}
