<?php

namespace MrJohnMain\Nina\Tests\Feature\Commerce;

use MrJohnMain\Nina\Library\Checkout;
use MrJohnMain\Nina\Tests\CommerceTestCase;

/**
 * What an order's own page tells its customer about where it has got to
 */
class OrderStatusMessagesTest extends CommerceTestCase
{
    public function test_a_refunded_order_says_the_money_has_been_returned(): void
    {
        $order = $this->paidOrder();
        app(Checkout::class)->refund($this->payment($order));

        $this->assertSame('Refunded', $order->refresh()->status);
        $this->get($order->url)->assertSee('This order was refunded, and £25.00 returned to you.');
    }

    public function test_a_paid_order_still_thanks_its_customer(): void
    {
        $this->get($this->paidOrder()->url)->assertSee('Thank you for your order.');
    }
}
