<?php

namespace MrJohnMain\Nina\Tests\Feature\Commerce;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Support\Facades\Exceptions;
use MrJohnMain\Nina\Models\Basket;
use MrJohnMain\Nina\Models\BasketItem;
use MrJohnMain\Nina\Tests\CommerceTestCase;

class ReconcileOrdersTest extends CommerceTestCase
{
    public function test_a_payment_nobody_told_us_about_is_found(): void
    {
        $order = $this->placedOrder();
        $this->stripe->pay('cs1');
        $this->travel(2)->hours();

        $this->artisan('nina:reconcile-orders')->expectsOutputToContain('Paid')->assertExitCode(0);

        $this->assertNotNull($order->fresh()->charged_at);
    }

    public function test_an_order_nobody_paid_for_lets_go_of_its_stock(): void
    {
        $product = $this->product();
        $order = $this->placedOrder($product);
        $this->travel(2)->hours();

        $this->artisan('nina:reconcile-orders')->assertExitCode(0);

        $this->assertSame(['Cancelled', 10], [$order->fresh()->status, $product->fresh()->quantity]);
    }

    public function test_someone_still_paying_is_left_alone(): void
    {
        $order = $this->placedOrder();

        $this->artisan('nina:reconcile-orders')->assertExitCode(0);

        $this->assertNull($order->fresh()->cancelled_at);
    }

    public function test_an_order_interrupted_before_reaching_stripe_is_cancelled(): void
    {
        $order = $this->placedOrder();
        $this->payment($order)->update(['provider_session' => null]);
        $this->travel(2)->hours();

        $this->artisan('nina:reconcile-orders')->assertExitCode(0);

        $this->assertSame('Cancelled', $order->fresh()->status);
    }

    public function test_a_slow_payment_is_checked_without_being_stopped(): void
    {
        $order = $this->placedOrder();
        $this->webhook('checkout.session.completed', $this->stripe->payLater('cs1'));
        $this->travel(2)->days();
        $this->artisan('nina:reconcile-orders')->assertExitCode(0);
        $this->assertSame('Processing payment', $order->fresh()->status);
        $this->stripe->pay('cs1');

        $this->artisan('nina:reconcile-orders')->assertExitCode(0);

        $this->assertSame('Paid', $order->fresh()->status);
    }

    public function test_an_outage_at_stripe_is_reported(): void
    {
        Exceptions::fake();
        $order = $this->placedOrder();
        $this->stripe->refuse = ['checkout/sessions' => 500];
        $this->travel(2)->hours();

        $this->artisan('nina:reconcile-orders')->assertExitCode(1);

        $this->assertNull($order->fresh()->cancelled_at);
    }

    public function test_baskets_guests_left_behind_are_cleared(): void
    {
        $this->addToBasket($this->product());
        $kept = Basket::create(['user_id' => $this->user()->id]);
        $this->travel(31)->days();

        $this->artisan('nina:reconcile-orders')->assertExitCode(0);

        $this->assertSame([[$kept->id], 0], [Basket::withTrashed()->pluck('id')->all(), BasketItem::withTrashed()->count()]);
    }

    public function test_a_basket_still_being_used_is_kept(): void
    {
        $this->addToBasket($this->product());
        $this->travel(31)->days();
        $this->basket()->items->first()->update(['quantity' => 2]);

        $this->artisan('nina:reconcile-orders')->assertExitCode(0);

        $this->assertSame(1, Basket::count());
    }

    public function test_it_is_scheduled_for_sites_that_sell(): void
    {
        $schedule = new Schedule();
        $kernel = new class(app(), app('events')) extends \MrJohnMain\Nina\Console\Kernel
        {
            public function fill(Schedule $schedule): void
            {
                $this->schedule($schedule);
            }
        };
        $kernel->fill($schedule);

        $this->assertTrue(collect($schedule->events())->contains(fn ($event) => str_contains($event->command, 'nina:reconcile-orders')));
    }
}
