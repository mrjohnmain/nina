<?php

namespace MrJohnMain\Nina\Tests\Feature\Commerce;

use Illuminate\Support\Facades\Notification;
use MrJohnMain\Nina\Library\Checkout;
use MrJohnMain\Nina\Listeners\StripeWebhook;
use MrJohnMain\Nina\Notifications\Order\Cancelled;
use MrJohnMain\Nina\Notifications\Order\Confirmation;
use MrJohnMain\Nina\Tests\CommerceTestCase;

class StripeWebhookTest extends CommerceTestCase
{
    public function test_a_finished_payment_settles_the_order(): void
    {
        $order = $this->placedOrder();

        $this->webhook('checkout.session.completed', $this->stripe->pay('cs1'))->assertOk();

        $this->assertSame('Paid', $order->fresh()->status);
        $this->assertNotNull($this->basket()->ordered_at);
    }

    public function test_hearing_twice_tells_the_customer_once(): void
    {
        $order = $this->placedOrder();
        $session = $this->stripe->pay('cs1');

        $this->webhook('checkout.session.completed', $session);
        $this->webhook('checkout.session.completed', $session)->assertOk();

        Notification::assertSentToTimes($order, Confirmation::class, 1);
    }

    public function test_a_forged_webhook_is_refused(): void
    {
        $order = $this->placedOrder();

        $this->webhook('checkout.session.completed', $this->stripe->pay('cs1'), 'whsec_guess')->assertForbidden();

        $this->assertNull($order->fresh()->charged_at);
    }

    public function test_nothing_is_believed_without_a_secret_to_check_it(): void
    {
        $order = $this->placedOrder();
        config(['cashier.webhook.secret' => null]);

        $this->webhook('checkout.session.completed', $this->stripe->pay('cs1'));

        $this->assertNull($order->fresh()->charged_at);
    }

    public function test_a_slow_payment_waits(): void
    {
        $order = $this->placedOrder();

        $this->webhook('checkout.session.completed', $this->stripe->payLater('cs1'))->assertOk();

        $this->assertSame('Processing payment', $order->fresh()->status);
        $this->get('/basket')->assertSee('Your basket is empty');
    }

    public function test_a_slow_payment_that_arrives_settles_the_order(): void
    {
        $order = $this->placedOrder();
        $this->webhook('checkout.session.completed', $this->stripe->payLater('cs1'));

        $this->webhook('checkout.session.async_payment_succeeded', $this->stripe->pay('cs1'))->assertOk();

        $this->assertSame('Paid', $order->fresh()->status);
    }

    public function test_a_slow_payment_that_fails_cancels_the_order(): void
    {
        $product = $this->product();
        $order = $this->placedOrder($product);
        $session = $this->stripe->payLater('cs1');
        $this->webhook('checkout.session.completed', $session);

        $this->webhook('checkout.session.async_payment_failed', $session)->assertOk();

        $this->assertSame(['Cancelled', 10], [$order->fresh()->status, $product->fresh()->quantity]);
        Notification::assertSentTo($order, Cancelled::class);
    }

    public function test_a_failure_heard_after_success_is_ignored(): void
    {
        $order = $this->paidOrder();

        $this->webhook('checkout.session.async_payment_failed', $this->stripe->sessions['cs1'])->assertOk();

        $this->assertSame('Paid', $order->fresh()->status);
    }

    public function test_running_out_of_time_returns_the_stock_once(): void
    {
        $product = $this->product();
        $order = $this->placedOrder($product);
        $expired = ['status' => 'expired'] + $this->stripe->sessions['cs1'];

        $this->webhook('checkout.session.expired', $expired);
        $this->webhook('checkout.session.expired', $expired)->assertOk();

        $this->assertSame(['Cancelled', 10], [$order->fresh()->status, $product->fresh()->quantity]);
        Notification::assertNothingSent();
    }

    public function test_sessions_for_anything_else_are_ignored(): void
    {
        $this->webhook('checkout.session.completed', ['id' => 'cs_subscription', 'status' => 'complete', 'payment_status' => 'paid'])->assertOk();

        Notification::assertNothingSent();
    }

    public function test_other_events_are_ignored(): void
    {
        $this->webhook('product.created', ['id' => 'prod_1'])->assertOk();

        Notification::assertNothingSent();
    }

    public function test_a_refund_made_at_stripe_is_recorded(): void
    {
        $order = $this->paidOrder();

        $this->webhook('charge.refunded', ['id' => 'ch_1', 'payment_intent' => 'pi_cs1', 'amount_refunded' => 1000])->assertOk();

        $this->assertSame(['Partly refunded', 10.0, 'Paid'], [$this->payment($order)->status, $order->fresh()->refunded, $order->fresh()->status]);
    }

    public function test_refunds_heard_out_of_order_keep_the_latest(): void
    {
        $order = $this->paidOrder();

        $this->webhook('charge.refunded', ['id' => 'ch_1', 'payment_intent' => 'pi_cs1', 'amount_refunded' => 2500]);
        $this->webhook('charge.refunded', ['id' => 'ch_1', 'payment_intent' => 'pi_cs1', 'amount_refunded' => 1000]);

        $this->assertSame(['Refunded', 25.0], [$order->fresh()->status, $order->fresh()->refunded]);
    }

    public function test_a_refund_for_something_else_is_ignored(): void
    {
        $order = $this->paidOrder();

        $this->webhook('charge.refunded', ['id' => 'ch_1', 'payment_intent' => null, 'amount_refunded' => 1000])->assertOk();
        $this->webhook('charge.refunded', ['id' => 'ch_1', 'payment_intent' => 'pi_other', 'amount_refunded' => 1000])->assertOk();

        $this->assertSame(0.0, $order->fresh()->refunded);
    }

    public function test_cashiers_command_asks_for_the_events_this_needs(): void
    {
        $this->assertSame([], array_diff(StripeWebhook::EVENTS, config('cashier.webhook.events')));
        $this->assertContains('customer.subscription.updated', config('cashier.webhook.events'));
    }

    public function test_settling_works_whichever_arrives_first(): void
    {
        $order = $this->placedOrder();
        $session = $this->stripe->pay('cs1');
        app(Checkout::class)->sync($order);

        $this->webhook('checkout.session.completed', $session)->assertOk();

        Notification::assertSentToTimes($order, Confirmation::class, 1);
    }
}
