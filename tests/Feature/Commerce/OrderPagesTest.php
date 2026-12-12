<?php

namespace MrJohnMain\Nina\Tests\Feature\Commerce;

use MrJohnMain\Nina\Library\Checkout;
use MrJohnMain\Nina\Notifications\Admin\Order as AdminNotification;
use MrJohnMain\Nina\Notifications\Order\Cancelled;
use MrJohnMain\Nina\Notifications\Order\Confirmation;
use MrJohnMain\Nina\Notifications\Order\Refunded;
use MrJohnMain\Nina\Notifications\Order\Shipped;
use MrJohnMain\Nina\Tests\CommerceTestCase;

class OrderPagesTest extends CommerceTestCase
{
    public function test_a_guest_can_see_their_order_through_its_link(): void
    {
        $this->get($this->paidOrder()->url)->assertOk()->assertSee('Thank you for your order')->assertSee('2')->assertSee('£25.00')->assertSee('AB45 1AA')->assertSee('United Kingdom');
    }

    public function test_an_order_cannot_be_seen_without_its_link(): void
    {
        $this->get('/order/'.$this->paidOrder()->reference)->assertNotFound();
    }

    public function test_an_unknown_order_looks_the_same_as_a_hidden_one(): void
    {
        $this->get('/order/NOTHING')->assertNotFound();
    }

    public function test_someone_else_cannot_see_an_order(): void
    {
        $this->actingAs($this->user());
        $order = $this->paidOrder();

        $this->actingAs($this->user())->get('/order/'.$order->reference)->assertNotFound();
    }

    public function test_a_user_sees_their_own_orders(): void
    {
        $this->actingAs($this->user());
        $order = $this->paidOrder();

        $this->get('/order')->assertOk()->assertSee($order->reference)->assertSee('Paid');
        $this->get('/order/'.$order->reference)->assertOk()->assertSee('All of your orders');
    }

    public function test_an_order_given_up_on_is_not_listed(): void
    {
        $this->actingAs($this->user());
        $order = $this->placedOrder();

        $this->get('/order')->assertSee('You have not ordered anything yet')->assertDontSee($order->reference);
    }

    public function test_guests_have_no_list_of_orders(): void
    {
        $this->get('/order')->assertRedirect('/login');
    }

    public function test_a_product_page_can_be_bought_from(): void
    {
        $this->get('/product/'.$this->product()->reference)->assertOk()->assertSee('£12.50')->assertSee('Add to basket');
    }

    public function test_a_product_page_offers_the_options(): void
    {
        $product = $this->product();
        $this->option($product, ['cost' => 10]);
        $this->option($product, ['quantity' => 0], 'Small');

        $this->get('/product/'.$product->reference)->assertOk()->assertSeeText('From £10.00')->assertSee('Large (-£2.50)')->assertSee('Small, sold out');
    }

    public function test_a_product_page_says_when_it_has_sold_out(): void
    {
        $this->get('/product/'.$this->product(['quantity' => 0])->reference)->assertSee('Sold out')->assertDontSee('Add to basket');
    }

    public function test_a_product_page_without_a_price_only_describes_it(): void
    {
        $this->get('/product/'.$this->product(['cost' => 0])->reference)->assertOk()->assertDontSee('Add to basket')->assertDontSee('£0.00');
    }

    public function test_browsers_are_allowed_to_go_on_to_stripe(): void
    {
        config(['nina.security.csp' => 'enforce']);

        $this->assertStringContainsString("form-action 'self' https://checkout.stripe.com", $this->get('/basket')->headers->get('Content-Security-Policy'));
    }
}
