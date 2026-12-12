<?php

namespace MrJohnMain\Nina\Tests\Feature\Commerce;

use Illuminate\Support\Facades\Exceptions;
use Illuminate\Support\Facades\Notification;
use MrJohnMain\Nina\Library\Checkout;
use MrJohnMain\Nina\Models\Currency;
use MrJohnMain\Nina\Models\Order;
use MrJohnMain\Nina\Models\Payment;
use MrJohnMain\Nina\Models\Product;
use MrJohnMain\Nina\Models\ProductOptionType;
use MrJohnMain\Nina\Models\Shop;
use MrJohnMain\Nina\Models\VatRate;
use MrJohnMain\Nina\Models\Voucher;
use MrJohnMain\Nina\Notifications\Order\Cancelled;
use MrJohnMain\Nina\Notifications\Order\Refunded;
use MrJohnMain\Nina\Notifications\Order\Shipped;
use MrJohnMain\Nina\Tests\CommerceTestCase;
use PHPUnit\Framework\Attributes\DataProvider;

class AdminTest extends CommerceTestCase
{
    private const AJAX = ['HTTP_X-Requested-With' => 'XMLHttpRequest'];

    public function test_an_order_shows_everything_about_it(): void
    {
        $order = $this->paidOrder();

        $this->admin()->assertPanelSees($page = route('admin.order.show', $order->id), ['sam@example.invalid', 'Scarf', 'AB45 1AA', 'pi_cs1', 'Mark as shipped', 'Cancel and refund']);
        $this->assertSame('25.00', $this->panelField($page, 'amount')['value']);
    }

    public function test_an_unfinished_order_cannot_be_marked_as_shipped_or_paid(): void
    {
        $order = $this->placedOrder();

        $this->admin()->assertPanelSees(route('admin.order.show', $order->id), ['Cancel order'], ['Mark as']);
    }

    public function test_an_order_from_elsewhere_can_be_marked_as_paid(): void
    {
        $order = Order::create(['currency_id' => Currency::main()->id, 'cost' => 5]);

        $this->admin()->assertPanelSees(route('admin.order.show', $order->id), ['Mark as paid', 'There are no payments through this site.']);
        $this->admin()->post(route('admin.order.charge', $order->id))->assertOk();

        $this->assertSame('Paid', $order->fresh()->status);
    }

    public function test_an_order_is_not_for_the_public(): void
    {
        $order = $this->paidOrder();

        $this->actingAs($this->user())->get(route('admin.order.show', $order->id))->assertRedirect();
        $this->actingAs($this->user())->post(route('admin.order.cancel', $order->id))->assertRedirect();

        $this->assertNull($order->fresh()->cancelled_at);
    }

    public function test_shipping_tells_the_customer_once(): void
    {
        $order = $this->paidOrder();

        $this->admin()->post(route('admin.order.ship', $order->id))->assertOk();
        $this->admin()->post(route('admin.order.ship', $order->id))->assertStatus(422)->assertJsonPath('message', 'This order has already been shipped');

        $this->assertSame('Shipped', $order->fresh()->status);
        Notification::assertSentToTimes($order, Shipped::class, 1);
    }

    public function test_an_order_still_being_paid_for_cannot_be_shipped_or_charged(): void
    {
        $order = $this->placedOrder();

        $this->admin()->post(route('admin.order.ship', $order->id))->assertStatus(422);
        $this->admin()->post(route('admin.order.charge', $order->id))->assertStatus(422);

        $this->assertSame('Awaiting payment', $order->fresh()->status);
    }

    public function test_cancelling_a_paid_order_returns_the_money_and_stock(): void
    {
        $product = $this->product();
        $order = $this->paidOrder($product);

        $this->admin()->post(route('admin.order.cancel', $order->id))->assertOk();

        $this->assertSame([2500, 'pi_cs1'], [$this->stripe->sent('refunds')[0]['params']['amount'], $this->stripe->sent('refunds')[0]['params']['payment_intent']]);
        $this->assertSame(['Cancelled', 25.0, 10], [$order->fresh()->status, $order->fresh()->refunded, $product->fresh()->quantity]);
        Notification::assertSentToTimes($order, Cancelled::class, 1);
        Notification::assertNotSentTo($order, Refunded::class);
    }

    public function test_an_order_is_not_cancelled_if_the_money_cannot_be_returned(): void
    {
        Exceptions::fake();
        $order = $this->paidOrder();
        $this->stripe->refuse = ['refunds' => 500];

        $this->admin()->post(route('admin.order.cancel', $order->id))->assertStatus(422);

        $this->assertSame(['Paid', 0.0], [$order->fresh()->status, $order->fresh()->refunded]);
    }

    public function test_cancelling_an_unfinished_order_stops_it_being_paid(): void
    {
        $order = $this->placedOrder();

        $this->admin()->post(route('admin.order.cancel', $order->id))->assertOk();

        $this->assertSame(['Cancelled', 'expired'], [$order->fresh()->status, $this->stripe->sessions['cs1']['status']]);
        Notification::assertNothingSent();
    }

    public function test_cancelling_just_after_it_was_paid_for_returns_the_money(): void
    {
        $order = $this->placedOrder();
        $this->stripe->pay('cs1');

        $this->admin()->post(route('admin.order.cancel', $order->id))->assertOk();

        $this->assertSame(['Cancelled', 25.0], [$order->fresh()->status, $order->fresh()->refunded]);
    }

    public function test_a_payment_under_way_cannot_be_cancelled(): void
    {
        $order = $this->placedOrder();
        $this->webhook('checkout.session.completed', $this->stripe->payLater('cs1'));

        $this->admin()->post(route('admin.order.cancel', $order->id))->assertStatus(422);

        $this->assertSame('Processing payment', $order->fresh()->status);
    }

    public function test_a_finished_order_cannot_be_changed(): void
    {
        $cancelled = Order::create(['currency_id' => 1, 'cancelled_at' => now()]);
        $shipped = Order::create(['currency_id' => 1, 'shipped_at' => now()]);
        $paid = Order::create(['currency_id' => 1, 'charged_at' => now()]);
        $this->admin();

        $this->post(route('admin.order.cancel', $cancelled->id))->assertJsonPath('message', 'This order has already been cancelled');
        $this->post(route('admin.order.ship', $cancelled->id))->assertJsonPath('message', 'This order has already been cancelled');
        $this->post(route('admin.order.charge', $cancelled->id))->assertJsonPath('message', 'This order has already been cancelled');
        $this->post(route('admin.order.cancel', $shipped->id))->assertJsonPath('message', 'This order has already been shipped');
        $this->post(route('admin.order.charge', $paid->id))->assertJsonPath('message', 'This order has already been paid for');
    }

    public function test_part_of_a_payment_can_be_refunded(): void
    {
        $order = $this->paidOrder();
        $payment = $this->payment($order);

        $this->admin()->post(route('admin.order.payment.refund', [$order->id, $payment->id]), ['amount' => '5.50'])->assertOk();

        $this->assertSame([550, 'Partly refunded', 5.5], [$this->stripe->sent('refunds')[0]['params']['amount'], $payment->fresh()->status, $order->fresh()->refunded]);
        Notification::assertSentTo($order, Refunded::class);
        $this->assertPanelSees($page = route('admin.order.show', $order->id), ['£5.50']);
        $this->assertSame('19.50', $this->panelField($page, 'amount')['value']);
    }

    public function test_the_rest_can_be_refunded_later(): void
    {
        $order = $this->paidOrder();
        $payment = $this->payment($order);
        $this->admin()->post(route('admin.payment.refund', $payment->id), ['amount' => 5]);

        $this->post(route('admin.payment.refund', $payment->id))->assertOk();

        $this->assertSame([500, 2000], array_column(array_column($this->stripe->sent('refunds'), 'params'), 'amount'));
        $this->assertSame(['Refunded', 'Refunded'], [$order->fresh()->status, $payment->fresh()->status]);
    }

    public function test_each_refund_can_only_happen_once(): void
    {
        $payment = $this->payment($this->paidOrder());
        app(Checkout::class)->refund($payment, 5);
        app(Checkout::class)->refund($payment, 5);

        $keys = array_map(fn ($request) => collect($request['headers'])->first(fn ($header) => str_starts_with($header, 'Idempotency-Key')), $this->stripe->sent('refunds'));

        $this->assertCount(2, array_unique($keys));
    }

    public function test_no_more_than_was_paid_can_be_refunded(): void
    {
        $payment = $this->payment($this->paidOrder());

        $this->admin()->post(route('admin.payment.refund', $payment->id), ['amount' => 25.01])->assertStatus(422)->assertJsonPath('message', 'The most that can be refunded is £25.00');
        $this->postJson(route('admin.payment.refund', $payment->id), ['amount' => -5])->assertStatus(422);

        $this->assertSame([], $this->stripe->sent('refunds'));
    }

    public function test_a_refund_stripe_refuses_is_not_recorded(): void
    {
        Exceptions::fake();
        $payment = $this->payment($this->paidOrder());
        $this->stripe->refuse = ['refunds' => 500];

        $this->admin()->post(route('admin.payment.refund', $payment->id))->assertStatus(422);

        $this->assertSame('Paid', $payment->fresh()->status);
    }

    public function test_a_stripe_payment_cannot_be_marked_as_taken(): void
    {
        $payment = $this->payment($this->placedOrder());

        $this->admin()->post(route('admin.payment.charge', $payment->id))->assertStatus(422);

        $this->assertNull($payment->fresh()->charged_at);
    }

    public function test_a_payment_is_shown_with_its_order(): void
    {
        $order = $this->paidOrder();
        $loose = Payment::create(['currency_id' => 1, 'reference' => 'loose']);

        $this->admin()->get(route('admin.payment.show', $this->payment($order)->id))->assertRedirect(route('admin.order.show', $order->id));
        $this->get(route('admin.payment.show', $loose->id))->assertRedirect(route('admin.payment.index'));
        $this->assertPanelSees(route('admin.payment.index'), [$order->reference, 'loose']);
    }

    public function test_a_payment_never_taken_says_so(): void
    {
        $order = $this->placedOrder();
        $this->assertSame('Awaiting payment', $this->payment($order)->status);
        app(Checkout::class)->abandon($order);

        $this->assertSame('Not taken', $this->payment($order)->status);
    }

    public function test_only_orders_to_send_are_new(): void
    {
        $this->placedOrder();
        $this->assertSame(0, Order::new()->count());
        $paid = $this->paidOrder();

        $this->assertSame([$paid->id], Order::new()->ordered()->pluck('id')->all());
    }

    public function test_orders_can_be_found_by_how_they_are_getting_on(): void
    {
        $order = $this->paidOrder();
        app(Checkout::class)->ship($order);
        $cancelled = $this->placedOrder();
        app(Checkout::class)->abandon($cancelled);
        app(Checkout::class)->refund($this->payment($order));

        $this->assertSame([$order->id], Order::shipped()->pluck('id')->all());
        $this->assertSame([$order->id], Order::charged()->pluck('id')->all());
        $this->assertContains($cancelled->id, Order::cancelled()->pluck('id')->all());
        $this->assertSame(1, Payment::refunded()->count());
    }

    public static function forms(): array
    {
        return [
            'voucher' => ['voucher', Voucher::class, ['name' => 'Spring', 'reference' => 'spring', 'percentage' => 1, 'value' => 10, 'max_uses' => 0, 'active' => 1], ['value' => 20]],
            'currency' => ['currency', Currency::class, ['name' => 'Euro', 'symbol' => '€', 'code' => 'EUR', 'exchange_rate' => 1.2, 'active' => 1], ['exchange_rate' => 1.3]],
            'VAT rate' => ['vat-rate', VatRate::class, ['name' => 'Full', 'value' => 20, 'active' => 1], ['value' => 17.5]],
            'shop' => ['shop', Shop::class, ['name' => 'Market', 'reference' => 'market', 'active' => 1], ['reference' => 'bazaar']],
        ];
    }

    #[DataProvider('forms')]
    public function test_a_record_can_be_managed(string $route, string $class, array $record, array $change): void
    {
        $this->admin();

        $this->assertSame('', (string) $this->panelField(route("admin.$route.create"), 'name')['value']);
        $this->post(route("admin.$route.store"), $record, self::AJAX)->assertOk();
        $saved = $class::latest('id')->first();
        $this->assertPanelSees(route("admin.$route.index"), [$record['name']]);
        $this->assertSame($record['name'], $this->panelField(route("admin.$route.edit", $saved->id), 'name')['value']);
        $this->put(route("admin.$route.update", $saved->id), array_merge($record, $change), self::AJAX)->assertOk();

        $this->assertEquals(current($change), $saved->fresh()->{key($change)});
    }

    public function test_a_voucher_is_listed_and_can_be_deleted(): void
    {
        $voucher = $this->voucher(['start_at' => '2026-01-01 09:00', 'max_uses' => 5]);

        $this->admin()->assertPanelSees(route('admin.voucher.index'), ['SALE', '0 of 5', '2026-01-01T09:00']);
        $this->delete(route('admin.voucher.destroy', $voucher->id))->assertRedirect(route('admin.voucher.index'));

        $this->assertNull(Voucher::findByCode('SALE'));
    }

    public function test_a_voucher_code_belongs_to_one_voucher_at_a_time(): void
    {
        $voucher = $this->voucher();
        $another = ['name' => 'Again', 'reference' => 'sale', 'percentage' => 0, 'value' => 5, 'max_uses' => 0];
        $this->admin()->postJson(route('admin.voucher.store'), $another)->assertJsonValidationErrors('reference');

        $voucher->delete();

        $this->postJson(route('admin.voucher.store'), $another)->assertOk();
    }

    public function test_a_voucher_cannot_take_off_more_than_everything(): void
    {
        $this->admin()->postJson(route('admin.voucher.store'), ['name' => 'Wild', 'reference' => 'wild', 'percentage' => 1, 'value' => 101, 'max_uses' => 0])->assertJsonValidationErrors('value');
    }

    public function test_a_voucher_cannot_end_before_it_starts(): void
    {
        $this->admin()->postJson(route('admin.voucher.store'), ['name' => 'Odd', 'reference' => 'odd', 'value' => 1, 'max_uses' => 0, 'start_at' => '2026-02-01', 'end_at' => '2026-01-01'])->assertJsonValidationErrors('end_at');
    }

    public function test_a_voucher_cannot_last_longer_than_the_database_can_record(): void
    {
        $this->admin()->postJson(route('admin.voucher.store'), ['name' => 'Long', 'reference' => 'long', 'value' => 1, 'max_uses' => 0, 'end_at' => '2099-01-01'])->assertJsonValidationErrors('end_at');
    }

    public function test_customers_cannot_make_vouchers(): void
    {
        $this->actingAs($this->user())->post(route('admin.voucher.store'), ['name' => 'Mine', 'reference' => 'mine', 'value' => 100, 'percentage' => 1, 'max_uses' => 0]);

        $this->assertSame(0, Voucher::count());
    }

    public function test_a_product_is_saved_with_its_price_and_options(): void
    {
        $rate = $this->vatRate(20);
        $type = ProductOptionType::create(['name' => 'Size', 'reference' => 'size', 'active' => true]);
        $value = $type->values()->create(['name' => 'Large', 'reference' => 'large', 'active' => true]);

        $this->admin()->post(route('admin.product.store'), [
            'name' => 'Hat', 'reference' => 'hat', 'published_at' => '01/01/2026', 'active' => 1, 'cost' => '9.99', 'quantity' => 150, 'vat_rate_id' => $rate->id,
            'product_option_id' => ['new'], 'product_option_type_value_id' => ['new' => $value->id], 'product_option_cost' => ['new' => '11.49'], 'product_option_quantity' => ['new' => 3], 'product_option_active' => ['new' => 1],
        ], self::AJAX)->assertOk();

        $product = Product::findByReference('hat');

        $this->assertEquals([9.99, 150, 11.49, 3], [$product->cost, $product->quantity, $product->options->first()->cost, $product->options->first()->quantity]);
        $this->assertSame([$product->id, 'Size'], [$rate->products()->first()->id, $value->type()->first()->name]);
        $this->assertSame([1, 1], [$type->valuesForProduct($product)->count(), $type->activeValuesForProduct($product)->count()]);
        $page = route('admin.product.edit', $product->id);
        $this->assertEquals([9.99, 150, 11.49], [$this->panelField($page, 'cost')['value'], $this->panelField($page, 'quantity')['value'], $this->panelField($page, 'options')['items'][0]['values']['product_option_cost']]);
    }

    public function test_saving_options_without_prices_leaves_them_alone(): void
    {
        $product = $this->product();
        $option = $this->option($product, ['cost' => 8, 'quantity' => 4]);

        $this->admin()->put(route('admin.product.update', $product->id), [
            'name' => 'Scarf', 'reference' => $product->reference,
            'product_option_id' => [$option->id], 'product_option_type_value_id' => [$option->id => $option->product_option_type_value_id], 'product_option_active' => [$option->id => 1],
        ], self::AJAX)->assertOk();

        $this->assertEquals([8, 4], [$option->fresh()->cost, $option->fresh()->quantity]);
    }

    public function test_another_products_option_cannot_be_taken(): void
    {
        $theirs = $this->option($this->product());
        $product = $this->product();

        $this->admin()->put(route('admin.product.update', $product->id), [
            'name' => 'Scarf', 'reference' => $product->reference,
            'product_option_id' => [$theirs->id], 'product_option_type_value_id' => [$theirs->id => $theirs->product_option_type_value_id],
        ], self::AJAX);

        $this->assertNotSame($product->id, $theirs->fresh()->product_id);
    }

    public function test_a_negative_price_is_refused(): void
    {
        $this->admin()->postJson(route('admin.product.store'), ['name' => 'Hat', 'reference' => 'hat', 'cost' => -1])->assertJsonValidationErrors('cost');
    }

    public function test_the_product_form_has_its_options_attributes_and_links(): void
    {
        $product = $this->product();
        $option = $this->option($product);
        $attribute = $product->attributes()->create(['product_attribute_type_id' => \MrJohnMain\Nina\Models\ProductAttributeType::create(['name' => 'Cloth', 'reference' => 'cloth', 'active' => true])->id, 'content' => 'Wool', 'active' => true]);
        $product->purchaseUrls()->create(['url' => 'https://example.com/scarf']);
        $page = route('admin.product.edit', $product->id);
        $this->admin();

        $this->assertSame([$option->id, $attribute->id], [$this->panelField($page, 'options')['items'][0]['id'], $this->panelField($page, 'attributes')['items'][0]['id']]);
        $this->assertSame(['Wool', 'https://example.com/scarf'], [$this->panelField($page, 'attributes')['items'][0]['values']['product_attribute_content'], $this->panelField($page, 'purchase_urls')['items'][0]['values']['purchase_url_url']]);
    }

    public function test_an_options_image_is_saved_with_it(): void
    {
        $directory = sys_get_temp_dir().'/nina-option-'.uniqid();
        config(['nina.path.image.upload.product-option' => $directory.'/upload', 'nina.path.image.full.product-option' => $directory.'/full', 'nina.path.image.archive.product-option' => $directory.'/archive']);
        $product = $this->product();
        $value = $this->option($this->product())->product_option_type_value_id;
        $this->admin()->post(route('admin.product.option.image.store', [$product->identifier, 'new-1']), ['file' => \Illuminate\Http\UploadedFile::fake()->image('new-1-hat.png', 20, 20)])->assertOk();

        $this->put(route('admin.product.update', $product->id), [
            'name' => 'Scarf', 'reference' => $product->reference, 'product_option_id' => ['new-1'], 'product_option_type_value_id' => ['new-1' => $value], 'product_option_active' => ['new-1' => 1],
            'image-product-option' => ['new-1' => ['new-1-hat.png']],
        ], self::AJAX)->assertOk();

        $this->assertSame(1, $product->options()->first()->images()->count());
        \Illuminate\Support\Facades\File::deleteDirectory($directory);
    }

    public function test_option_types_can_be_edited(): void
    {
        $type = ProductOptionType::create(['name' => 'Size', 'reference' => 'size', 'active' => true]);

        $value = $type->values()->create(['name' => 'Large', 'reference' => 'large', 'active' => true]);

        $this->assertSame('Large', $this->admin()->panelField(route('admin.product-option-type.edit', $type->id), 'values')['items'][0]['values']['product_option_type_value_name']);
        $this->put(route('admin.product-option-type.update', $type->id), ['name' => 'Size', 'reference' => 'size', 'active' => 1, 'product_option_type_value_id' => ['new-1'], 'product_option_type_value_delete' => [$value->id], 'product_option_type_value_name' => ['new-1' => 'Small'], 'product_option_type_value_reference' => ['new-1' => 'small'], 'product_option_type_value_active' => ['new-1' => 1]], self::AJAX)->assertOk();
        $this->assertSame(['Small'], $type->values()->pluck('name')->all());
    }
}
