<?php

namespace MrJohnMain\Nina\Tests\Feature\Commerce;

use Illuminate\Foundation\Testing\RefreshDatabaseState;
use Illuminate\Support\Facades\Route;
use MrJohnMain\Nina\Library\StripePayments;
use MrJohnMain\Nina\Tests\CommerceTestCase;

/**
 * A site with nothing on but a shop, so that commerce cannot come to depend on the rest.
 */
class CommerceSetupTest extends CommerceTestCase
{
    protected function connectionsToTransact(): array
    {
        return [];
    }

    protected function setUp(): void
    {
        RefreshDatabaseState::$migrated = false;

        parent::setUp();
    }

    protected function tearDown(): void
    {
        RefreshDatabaseState::$migrated = false;

        parent::tearDown();
    }

    protected function getEnvironmentSetUp($app): void
    {
        parent::getEnvironmentSetUp($app);

        foreach (array_keys($app['config']->get('nina.components')) as $component) {
            $app['config']->set('nina.components.'.$component, in_array($component, ['product', 'commerce']));
        }

        $app['config']->set('nina.routes.only-enabled-components', true);
    }

    public function test_someone_can_buy_something(): void
    {
        $order = $this->placedOrder();

        $this->webhook('checkout.session.completed', $this->stripe->pay('cs1'))->assertOk();

        $this->assertSame('Paid', $order->fresh()->status);
    }

    public function test_the_admin_area_works(): void
    {
        $order = $this->paidOrder();
        $this->admin();

        $this->get('/admin')->assertOk();
        $this->get(route('admin.order.show', $order->id))->assertOk();
    }

    public function test_the_webhook_exists_without_paid_plans(): void
    {
        $this->assertTrue(Route::has('cashier.webhook'));
        $this->assertNotContains('customer.subscription.updated', config('cashier.webhook.events'));
    }

    public function test_the_doctor_says_when_nobody_can_pay(): void
    {
        config(['cashier.secret' => null]);

        $this->artisan('nina:doctor')->expectsOutputToContain('Stripe is not set up, so nobody can pay.');
        $this->assertFalse(app(StripePayments::class)->available());
    }

    public function test_the_doctor_says_when_there_is_nothing_to_sell(): void
    {
        config(['nina.components.product' => false]);

        $this->artisan('nina:doctor')->expectsOutputToContain('there is nothing to sell');
    }
}
