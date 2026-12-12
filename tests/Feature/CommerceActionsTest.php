<?php

namespace MrJohnMain\Nina\Tests\Feature;

use MrJohnMain\Nina\Models\Currency;
use MrJohnMain\Nina\Models\Order;
use MrJohnMain\Nina\Models\Payment;
use MrJohnMain\Nina\Tests\FeatureTestCase;
use PHPUnit\Framework\Attributes\DataProvider;

class CommerceActionsTest extends FeatureTestCase
{
    private const ADMIN_LEVEL = 2;

    private function order(): Order
    {
        return Order::withoutEvents(fn () => Order::create(['currency_id' => 1, 'reference' => uniqid('order')]));
    }

    private function payment(?Order $order = null, array $attributes = []): Payment
    {
        return Payment::withoutEvents(fn () => Payment::create(array_merge(['currency_id' => 1, 'reference' => uniqid('payment'), 'order_id' => $order?->id], $attributes)));
    }

    private function chargedPayment(?Order $order = null): Payment
    {
        return $this->payment($order, ['charged_at' => now()]);
    }

    private function currency(): Currency
    {
        return Currency::withoutEvents(fn () => Currency::forceCreate(['id' => 1, 'name' => 'Pound', 'symbol' => '£']));
    }

    private function admin()
    {
        return $this->actingAs($this->user(['level' => self::ADMIN_LEVEL]));
    }

    public static function orderActions(): array
    {
        return [
            'ship' => ['admin.order.ship', 'shipped_at'],
            'charge' => ['admin.order.charge', 'charged_at'],
            'cancel' => ['admin.order.cancel', 'cancelled_at'],
        ];
    }

    public static function paymentActions(): array
    {
        return [
            'charge' => ['admin.payment.charge', 'charged_at', []],
            'refund' => ['admin.payment.refund', 'refunded_at', ['charged_at' => '2026-01-01 00:00:00']],
        ];
    }

    #[DataProvider('orderActions')]
    public function test_an_order_action_reports_success(string $route, string $column): void
    {
        $this->admin()->post(route($route, $this->order()->id))->assertOk();
    }

    #[DataProvider('orderActions')]
    public function test_an_order_action_is_recorded(string $route, string $column): void
    {
        $order = $this->order();

        $this->admin()->post(route($route, $order->id));

        $this->assertNotNull($order->fresh()->$column);
    }

    #[DataProvider('paymentActions')]
    public function test_a_payment_action_reports_success(string $route, string $column, array $attributes): void
    {
        $this->admin()->post(route($route, $this->payment(null, $attributes)->id))->assertOk();
    }

    #[DataProvider('paymentActions')]
    public function test_a_payment_action_is_recorded(string $route, string $column, array $attributes): void
    {
        $payment = $this->payment(null, $attributes);

        $this->admin()->post(route($route, $payment->id));

        $this->assertNotNull($payment->fresh()->$column);
    }

    public function test_refunding_through_an_order_reports_success(): void
    {
        $order = $this->order();

        $this->admin()->post(route('admin.order.payment.refund', [$order->id, $this->chargedPayment($order)->id]))->assertOk();
    }

    public function test_refunding_through_an_order_refunds_that_payment(): void
    {
        $this->payment();
        $order = $this->order();
        $this->order();
        $payment = $this->chargedPayment($order);

        $this->admin()->post(route('admin.order.payment.refund', [$order->id, $payment->id]));

        $this->assertNotNull($payment->fresh()->refunded_at);
    }

    public function test_refunding_through_an_order_leaves_other_payments_alone(): void
    {
        $order = $this->order();
        $bystander = Payment::withoutEvents(fn () => Payment::forceCreate(['id' => $order->id, 'currency_id' => 1, 'reference' => uniqid('payment'), 'charged_at' => now()]));

        $this->admin()->post(route('admin.order.payment.refund', [$order->id, $this->chargedPayment($order)->id]));

        $this->assertNull($bystander->fresh()->refunded_at);
    }

    public function test_a_payment_on_another_order_cannot_be_refunded_through_this_one(): void
    {
        $order = $this->order();
        $other = $this->chargedPayment($this->order());

        $this->admin()->post(route('admin.order.payment.refund', [$order->id, $other->id]));

        $this->assertNull($other->fresh()->refunded_at);
    }

    public function test_a_payment_cannot_be_refunded_before_it_is_charged(): void
    {
        $payment = $this->payment();

        $this->admin()->post(route('admin.payment.refund', $payment->id));

        $this->assertNull($payment->fresh()->refunded_at);
    }

    public function test_a_payment_cannot_be_refunded_twice(): void
    {
        $payment = $this->payment(null, ['charged_at' => now(), 'refunded_at' => now()]);

        $this->admin()->post(route('admin.payment.refund', $payment->id))->assertStatus(422);
    }

    public function test_a_payment_cannot_be_charged_twice(): void
    {
        $this->admin()->post(route('admin.payment.charge', $this->chargedPayment()->id))->assertStatus(422);
    }

    public function test_a_refund_refused_through_an_order_says_why(): void
    {
        $order = $this->order();

        $this->admin()->post(route('admin.order.payment.refund', [$order->id, $this->payment($order)->id]))->assertStatus(422);
    }

    public function test_the_order_list_shows_an_order(): void
    {
        $this->currency();
        $order = $this->order();

        $this->admin()->assertPanelSees(route('admin.order.index'), [$order->reference]);
    }

    public function test_the_newest_orders_and_payments_come_first(): void
    {
        $this->admin();

        foreach (['order', 'payment'] as $type) {
            $this->assertSame(['created_at', 'desc'], array_values(array_slice($this->panel(route("admin.$type.index"))['state'], 2)));
        }
    }

    public function test_a_new_order_does_not_break_the_rest_of_the_admin_area(): void
    {
        $order = $this->order();
        $order->update(['charged_at' => now()]);

        $this->assertSame(1, collect($this->admin()->panel(route('admin.user.index'))['shell']['areas'])->firstWhere('name', 'Shop')['count']);
    }

    public function test_the_order_list_marks_a_charged_order(): void
    {
        $this->currency();
        $this->order()->update(['charged_at' => now()]);

        $this->assertSame(['Paid', 'info'], $this->admin()->panel(route('admin.order.index'))['records']['data'][0]['cells']['status']);
    }

    public function test_the_payment_list_marks_a_charged_payment(): void
    {
        $this->currency();
        $this->chargedPayment();

        $this->assertSame(['Paid', 'good'], $this->admin()->panel(route('admin.payment.index'))['records']['data'][0]['cells']['status']);
    }

    public function test_an_orders_payments_go_to_the_order_payment_controller(): void
    {
        $this->assertStringContainsString('Admin\Order\PaymentController', \Illuminate\Support\Facades\Route::getRoutes()->getByName('admin.order.payment.show')->getActionName());
    }

    public function test_an_orders_payments_are_on_its_own_page(): void
    {
        $order = $this->order();

        $this->admin()->get(route('admin.order.payment.index', $order->id))->assertRedirect(route('admin.order.show', $order->id));
        $this->get(route('admin.order.payment.show', [$order->id, $this->payment($order)->id]))->assertRedirect(route('admin.order.show', $order->id));
    }
}
