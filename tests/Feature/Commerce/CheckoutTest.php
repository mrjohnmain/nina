<?php

namespace MrJohnMain\Nina\Tests\Feature\Commerce;

use Illuminate\Support\Facades\Exceptions;
use Illuminate\Support\Facades\Notification;
use MrJohnMain\Nina\Exceptions\CheckoutException;
use MrJohnMain\Nina\Library\Checkout;
use MrJohnMain\Nina\Models\Address;
use MrJohnMain\Nina\Models\Basket;
use MrJohnMain\Nina\Models\Order;
use MrJohnMain\Nina\Models\Product;
use MrJohnMain\Nina\Notifications\Admin\Order as AdminNotification;
use MrJohnMain\Nina\Notifications\Order\Confirmation;
use MrJohnMain\Nina\Tests\CommerceTestCase;

class CheckoutTest extends CommerceTestCase
{
    private const DELIVERY = ['post' => ['name' => 'Post', 'cost' => 4], 'courier' => ['name' => 'Courier', 'cost' => 9]];

    private function completeUrl(Order $order): string
    {
        return $this->stripe->sent('checkout/sessions')[0]['params']['success_url'];
    }

    private function cancelUrl(): string
    {
        return $this->stripe->sent('checkout/sessions')[0]['params']['cancel_url'];
    }

    public function test_an_empty_basket_cannot_be_checked_out(): void
    {
        $this->get('/checkout')->assertRedirect('/basket');
        $this->checkout()->assertSessionHas('error', 'Your basket is empty.');
    }

    public function test_a_basket_that_has_been_emptied_cannot_be_checked_out(): void
    {
        $this->addToBasket($this->product());
        $this->basket()->items()->delete();

        $this->checkout()->assertSessionHas('error', 'Your basket is empty.');
    }

    public function test_the_checkout_shows_what_is_being_bought(): void
    {
        $this->addToBasket($this->product(['vat_rate_id' => $this->vatRate(20)->id]), 2);

        $this->get('/checkout')->assertOk()->assertSee('Scarf')->assertSee('2 × £12.50')->assertSee('£25.00')->assertSee('£4.17')->assertSee('Place order and pay');
    }

    public function test_the_checkout_fills_in_what_it_knows(): void
    {
        $user = $this->user();
        Address::create(['user_id' => $user->id, 'billing' => true, 'line_1' => '5 Known Street']);
        $this->actingAs($user);
        $this->addToBasket($this->product());

        $this->get('/checkout')->assertSee($user->email)->assertSee('5 Known Street');
    }

    public function test_a_country_is_only_asked_for_when_there_is_a_choice(): void
    {
        $this->addToBasket($this->product());
        $this->get('/checkout')->assertDontSee('id="country-billing"', false);

        config(['nina.commerce.countries' => ['GB' => 'United Kingdom', 'IE' => 'Ireland']]);

        $this->get('/checkout')->assertSee('id="country-billing"', false);
    }

    public function test_checking_out_goes_to_stripe(): void
    {
        $this->addToBasket($this->product());

        $this->checkout()->assertRedirect('https://checkout.stripe.com/pay/cs1');
    }

    public function test_stripe_is_asked_for_the_right_money(): void
    {
        config(['nina.commerce.delivery' => self::DELIVERY]);
        $this->addToBasket($this->product(), 2);
        $this->checkout(['delivery_method' => 'post']);

        $lines = $this->stripe->sent('checkout/sessions')[0]['params']['line_items'];

        $this->assertSame([[2, 1250, 'Scarf'], [1, 400, 'Post']], array_map(fn ($line) => [$line['quantity'], $line['price_data']['unit_amount'], $line['price_data']['product_data']['name']], $lines));
        $this->assertSame('29.00', number_format(Order::first()->cost, 2));
    }

    public function test_stripe_can_only_be_asked_once_for_each_payment(): void
    {
        $order = $this->placedOrder();

        $this->assertContains('Idempotency-Key: '.$this->payment($order)->reference, $this->stripe->sent('checkout/sessions')[0]['headers']);
    }

    public function test_the_time_to_pay_stays_within_what_stripe_allows(): void
    {
        $this->freezeSecond();
        config(['nina.commerce.payment-minutes' => 1]);
        $this->placedOrder();

        $this->assertSame(now()->addMinutes(31)->timestamp, $this->stripe->sent('checkout/sessions')[0]['params']['expires_at']);
    }

    public function test_an_order_copies_everything_about_the_sale(): void
    {
        $rate = $this->vatRate(20);
        $order = $this->placedOrder($this->product(['vat_rate_id' => $rate->id]));
        $item = $order->items->first();

        $this->assertSame(['Scarf', 2, 12.5, 4.17, 20.0], [$item->name, $item->quantity, (float) $item->cost, (float) $item->vat, (float) $item->vat_rate]);
        $this->assertSame(['Sam Buyer', 'sam@example.invalid', '07700 900000', 'AB45 1AA'], [$order->name, $order->email, $order->telephone, $order->delivery_address['postcode']]);
    }

    public function test_a_different_delivery_address_is_used(): void
    {
        $this->addToBasket($this->product());
        $details = $this->details(['use_address_billing' => 0]);

        foreach (['line_1' => '2 Low Road', 'town' => 'Turriff', 'postcode' => 'AB53 1AA', 'country' => 'GB'] as $field => $value) {
            $details[$field]['delivery'] = $value;
        }

        $this->post('/checkout', $details)->assertSessionHasNoErrors();

        $this->assertSame(['1 High Street', '2 Low Road'], [Order::first()->billing_address['line_1'], Order::first()->delivery_address['line_1']]);
    }

    public function test_a_different_delivery_address_must_be_given(): void
    {
        $this->addToBasket($this->product());

        $this->checkout(['use_address_billing' => 0])->assertSessionHasErrors(['line_1.delivery' => 'The delivery address field is required.']);
    }

    public function test_a_delivery_method_must_be_one_of_the_sites(): void
    {
        config(['nina.commerce.delivery' => self::DELIVERY]);
        $this->addToBasket($this->product());

        $this->checkout(['delivery_method' => 'teleport'])->assertSessionHasErrors('delivery_method');
        $this->checkout()->assertSessionHasErrors('delivery_method');
    }

    public function test_the_checkout_offers_each_way_of_delivering(): void
    {
        config(['nina.commerce.delivery' => self::DELIVERY]);
        $this->addToBasket($this->product());

        $this->get('/checkout')->assertSee('Post, £4.00')->assertSee('Courier, £9.00')->assertSee('£16.50');
    }

    private function deliverAbroad(): void
    {
        config([
            'nina.commerce.countries' => ['GB' => 'United Kingdom', 'IE' => 'Ireland', 'FR' => 'France'],
            'nina.commerce.delivery' => ['post' => ['name' => 'Post', 'cost' => 4, 'countries' => ['GB']], 'abroad' => ['name' => 'Airmail', 'cost' => 12, 'countries' => ['IE', 'FR']]],
        ]);
    }

    public function test_delivery_can_depend_on_the_country(): void
    {
        $this->deliverAbroad();
        $this->addToBasket($this->product());

        $this->checkout(['delivery_method' => 'post', 'country' => ['billing' => 'FR']])->assertSessionHasErrors(['delivery_method' => 'Please choose a way of delivering to that country.']);
        $this->checkout(['delivery_method' => 'abroad', 'country' => ['billing' => 'FR']])->assertSessionHasNoErrors();

        $this->assertEquals(12, Order::first()->delivery);
    }

    public function test_it_is_where_the_order_goes_that_counts(): void
    {
        $this->deliverAbroad();
        $this->addToBasket($this->product());
        $details = $this->details(['use_address_billing' => 0, 'delivery_method' => 'post']);

        foreach (['line_1' => 'Rue 1', 'town' => 'Paris', 'postcode' => '75001', 'country' => 'FR'] as $field => $value) {
            $details[$field]['delivery'] = $value;
        }

        $this->post('/checkout', $details)->assertSessionHasErrors('delivery_method');
    }

    private function collectBulkyThings(): Product
    {
        config(['nina.commerce.delivery' => [
            'post' => ['name' => 'Post', 'cost' => 4, 'not-with' => 'collection_only'],
            'collect' => ['name' => 'Collect', 'cost' => 0],
        ]]);

        $bike = $this->product(['name' => 'Bike', 'reference' => 'bike']);
        $bike->setParameter('collection_only', 1);

        return $bike;
    }

    public function test_a_way_of_delivering_can_be_ruled_out_by_what_is_in_the_basket(): void
    {
        $this->addToBasket($this->collectBulkyThings());
        $this->addToBasket($this->product());

        $this->get('/checkout')->assertSee('Collect, free')->assertDontSee('Post, £4.00');
        $this->checkout(['delivery_method' => 'post'])->assertSessionHasErrors('delivery_method');
        $this->checkout(['delivery_method' => 'collect'])->assertSessionHasNoErrors();

        $this->assertEquals(0, Order::first()->delivery);
    }

    public function test_a_way_of_delivering_is_offered_without_what_rules_it_out(): void
    {
        $this->collectBulkyThings();
        $this->addToBasket($this->product());

        $this->get('/checkout')->assertSee('Post, £4.00')->assertSee('Collect, free');
        $this->checkout(['delivery_method' => 'post'])->assertSessionHasNoErrors();
    }

    public function test_a_parameter_switched_off_rules_nothing_out(): void
    {
        $this->collectBulkyThings()->setParameter('collection_only', 0);
        $this->addToBasket(Product::where('reference', 'bike')->first());

        $this->get('/checkout')->assertSee('Post, £4.00');
    }

    public function test_the_checkout_starts_with_a_way_of_delivering_to_the_customer(): void
    {
        $this->deliverAbroad();
        $user = $this->user();
        Address::create(['user_id' => $user->id, 'billing' => true, 'country' => 'IE']);
        $this->addToBasket($this->product());
        $this->get('/checkout')->assertSee('£16.50');

        $this->actingAs($user);
        $this->addToBasket($this->product());

        $this->get('/checkout')->assertSee('£24.50')->assertSee('data-countries="IE FR"', false);
    }

    public function test_a_country_sent_as_nonsense_is_refused(): void
    {
        $this->deliverAbroad();
        $this->addToBasket($this->product());

        $this->checkout(['delivery_method' => 'post', 'country' => ['billing' => ['GB']]])->assertSessionHasErrors('country.billing');
    }

    public function test_somewhere_the_site_does_not_deliver_is_refused(): void
    {
        $this->addToBasket($this->product());

        $this->checkout(['country' => ['billing' => 'FR']])->assertSessionHasErrors('country.billing');
    }

    public function test_a_users_address_is_kept_for_next_time(): void
    {
        $user = $this->user();
        Address::create(['user_id' => $user->id, 'billing' => true, 'telephone_home' => '01261 000000']);
        $this->actingAs($user);
        $order = $this->placedOrder();

        $address = $user->addresses()->billing()->first();

        $this->assertSame(['1 High Street', 'GB', '01261 000000'], [$address->line_1, $address->country, $address->telephone_home]);
        $this->assertSame([$user->id, $address->id], [$order->user_id, $order->address->id]);
    }

    public function test_an_account_can_be_required(): void
    {
        config(['nina.commerce.guest-checkout' => false]);
        $this->addToBasket($this->product());

        $this->get('/checkout')->assertRedirect('/login');
        $this->checkout()->assertRedirect('/login');
    }

    public function test_logging_in_from_the_checkout_comes_back_to_it(): void
    {
        $user = $this->user();
        $this->addToBasket($this->product());
        $this->get('/checkout');

        $this->post('/login', ['email' => $user->email, 'password' => 'correct-password'])->assertRedirect('/checkout');
    }

    public function test_nobody_can_order_until_stripe_is_set_up(): void
    {
        $this->addToBasket($this->product());
        config(['cashier.webhook.secret' => null]);

        $this->get('/checkout')->assertSee('We cannot take payments just yet.')->assertDontSee('Place order and pay');
        $this->checkout()->assertSessionHas('error', 'We cannot take payments just yet.');
        $this->assertSame(0, Order::count());
    }

    public function test_stock_is_held_while_someone_pays(): void
    {
        $product = $this->product(['quantity' => 3]);
        $this->placedOrder($product, 2);

        $this->assertSame(1, $product->fresh()->quantity);
    }

    public function test_an_options_stock_is_held_rather_than_the_products(): void
    {
        $product = $this->product();
        $option = $this->option($product);
        $this->addToBasket($product, 2, $option);
        $this->checkout();

        $this->assertSame([10, 3], [$product->fresh()->quantity, $option->fresh()->quantity]);
    }

    public function test_stock_is_left_alone_when_it_is_not_tracked(): void
    {
        config(['nina.commerce.track-stock' => false]);
        $product = $this->product();
        $order = $this->placedOrder($product);
        app(Checkout::class)->abandon($order);

        $this->assertSame(10, $product->fresh()->quantity);
    }

    public function test_the_last_one_cannot_be_sold_twice(): void
    {
        $product = $this->product(['quantity' => 1]);
        $this->addToBasket($product);

        // Someone else buys it after the basket has been checked, and before it is taken
        Order::created(fn () => Product::whereKey($product->id)->update(['quantity' => 0]));

        $this->checkout()->assertSessionHas('error', 'Scarf has just sold out.');
        $this->assertSame([0, []], [Order::count(), $this->stripe->requests]);
    }

    public function test_something_that_sold_out_since_stops_the_order(): void
    {
        $product = $this->product();
        $this->addToBasket($product);
        $product->update(['quantity' => 0]);

        $this->checkout()->assertRedirect('/checkout')->assertSessionHas('error', 'Scarf has sold out.');
    }

    public function test_an_outage_at_stripe_leaves_nothing_behind(): void
    {
        Exceptions::fake();
        $product = $this->product();
        $this->addToBasket($product, 2);
        $this->stripe->refuse = ['checkout/sessions' => 500];

        $this->checkout()->assertRedirect('/checkout')->assertSessionHas('error');

        $this->assertSame([10, null, 'Cancelled'], [$product->fresh()->quantity, $this->basket()->order_id, Order::first()->status]);
    }

    public function test_coming_back_from_stripe_settles_the_order(): void
    {
        $order = $this->placedOrder();
        $this->stripe->pay('cs1');

        $this->get($this->completeUrl($order))->assertRedirect($order->url);

        $this->assertSame(['Paid', 'pi_cs1'], [$order->fresh()->status, $this->payment($order)->provider_reference]);
    }

    public function test_the_basket_is_kept_until_the_order_is_paid_for(): void
    {
        $order = $this->placedOrder();
        $this->get('/basket')->assertSee('Scarf');
        $this->stripe->pay('cs1');

        $this->get($this->completeUrl($order));

        $this->get('/basket')->assertSee('Your basket is empty');
    }

    public function test_coming_back_unpaid_does_not_count_as_paying(): void
    {
        $order = $this->placedOrder();

        $this->get($this->completeUrl($order))->assertRedirect($order->url);

        $this->get($order->url)->assertSee('We are confirming your payment');
        $this->assertNull($order->fresh()->charged_at);
    }

    public function test_coming_back_while_stripe_is_down_waits_for_the_webhook(): void
    {
        Exceptions::fake();
        $order = $this->placedOrder();
        $this->stripe->refuse = ['checkout/sessions' => 500];

        $this->get($this->completeUrl($order))->assertRedirect($order->url);
    }

    public function test_the_addresses_stripe_returns_to_cannot_be_made_up(): void
    {
        $order = $this->placedOrder();

        $this->get('/checkout/'.$order->reference.'/complete')->assertForbidden();
        $this->get('/checkout/'.$order->reference.'/cancel')->assertForbidden();
    }

    public function test_giving_up_keeps_the_basket_and_returns_the_stock(): void
    {
        $product = $this->product();
        $order = $this->placedOrder($product);

        $this->get($this->cancelUrl())->assertRedirect('/basket');

        $this->get('/basket')->assertSee('Scarf');
        $this->assertSame([10, 'Cancelled', 'expired'], [$product->fresh()->quantity, $order->fresh()->status, $this->stripe->sessions['cs1']['status']]);
    }

    public function test_giving_up_after_paying_shows_the_order(): void
    {
        $order = $this->placedOrder();
        $this->stripe->pay('cs1');

        $this->get($this->cancelUrl())->assertRedirect($order->url);

        $this->assertSame('Paid', $order->fresh()->status);
    }

    public function test_giving_up_while_stripe_is_down_changes_nothing(): void
    {
        Exceptions::fake();
        $order = $this->placedOrder();
        $this->stripe->refuse = ['checkout/sessions' => 500];

        $this->get($this->cancelUrl())->assertSessionHas('error');

        $this->assertNull($order->fresh()->cancelled_at);
    }

    public function test_checking_out_again_replaces_the_first_order(): void
    {
        $product = $this->product();
        $first = $this->placedOrder($product);
        $this->checkout()->assertRedirect('https://checkout.stripe.com/pay/cs2');

        $this->assertSame(['Cancelled', 'expired', 8], [$first->fresh()->status, $this->stripe->sessions['cs1']['status'], $product->fresh()->quantity]);
    }

    public function test_checking_out_again_after_paying_does_not_charge_twice(): void
    {
        $this->placedOrder();
        $this->stripe->pay('cs1');

        $this->checkout()->assertSessionHas('error', 'Your order has already gone through, so there is nothing more to pay.');

        $this->assertSame(1, Order::count());
    }

    public function test_a_second_click_stops_the_first_from_being_paid(): void
    {
        $this->addToBasket($this->product());
        $basket = $this->basket();

        // The second request arrives while the first is still waiting for Stripe
        $this->stripe->during = fn () => app(Checkout::class)->abandon(Order::first());

        $this->checkout()->assertSessionHas('error', 'Your order is already being processed.');

        $this->assertSame(['expired', null], [$this->stripe->sessions['cs1']['status'], $basket->fresh()->order_id]);
    }

    public function test_a_basket_ordered_by_another_request_cannot_be_ordered_again(): void
    {
        $this->addToBasket($this->product());
        $stale = $this->basket();
        $this->checkout();

        $this->expectException(CheckoutException::class);

        app(Checkout::class)->place($stale, ['name' => 'Sam']);
    }

    public function test_a_basket_that_has_already_been_bought_cannot_be_ordered_again(): void
    {
        $basket = Basket::create(['token' => 'done', 'ordered_at' => now()]);

        $this->expectExceptionMessage('Your order is already being processed.');

        app(Checkout::class)->place($basket, []);
    }

    public function test_the_customer_and_an_administrator_are_told_once(): void
    {
        $admin = $this->user(['level' => self::ADMIN_LEVEL]);
        $order = $this->paidOrder();
        app(Checkout::class)->settle($order, $this->payment($order), 'pi_again');

        Notification::assertSentToTimes($order, Confirmation::class, 1);
        Notification::assertSentToTimes($admin, AdminNotification::class, 1);
        $this->assertSame('pi_cs1', $this->payment($order)->provider_reference);
    }

    public function test_a_mail_outage_does_not_lose_the_payment(): void
    {
        Exceptions::fake();
        Notification::swap(new class
        {
            public function __call($method, $arguments)
            {
                throw new \RuntimeException('No mail today');
            }
        });
        $this->app->instance(\Illuminate\Contracts\Notifications\Dispatcher::class, Notification::getFacadeRoot());
        $order = $this->paidOrder();

        $this->assertSame('Paid', $order->status);
        Exceptions::assertReported(\RuntimeException::class);
    }

    public function test_an_order_paid_for_after_being_cancelled_is_reported(): void
    {
        Exceptions::fake();
        $order = $this->placedOrder();
        app(Checkout::class)->abandon($order);

        app(Checkout::class)->settle($order, $this->payment($order), 'pi_late');

        Exceptions::assertReported(fn (CheckoutException $exception) => str_contains($exception->getMessage(), $order->reference));
        Notification::assertNothingSent();
    }

    public function test_each_order_has_its_own_reference(): void
    {
        $first = Order::create(['currency_id' => 1]);
        $second = Order::create(['currency_id' => 1, 'reference' => $first->reference]);

        $this->assertNotSame($first->reference, $second->reference);
    }
}
