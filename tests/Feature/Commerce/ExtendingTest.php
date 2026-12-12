<?php

namespace MrJohnMain\Nina\Tests\Feature\Commerce;

use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Exceptions;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Notification;
use MrJohnMain\Nina\Events\Order as Events;
use MrJohnMain\Nina\Http\Requests\Checkout as CheckoutRequest;
use MrJohnMain\Nina\Library\Checkout;
use MrJohnMain\Nina\Library\OrderTotals;
use MrJohnMain\Nina\Library\StripePayments;
use MrJohnMain\Nina\Models\Order;
use MrJohnMain\Nina\Notifications\Order\Confirmation;
use MrJohnMain\Nina\Notifications\Order\Shipped;
use MrJohnMain\Nina\Tests\CommerceTestCase;
use PHPUnit\Framework\Attributes\DataProvider;

class SiteCheckoutRequest extends CheckoutRequest
{
    public function rules()
    {
        return parent::rules() + ['notes' => 'required|string'];
    }

    public function details()
    {
        return array_merge(parent::details(), ['telephone' => $this->notes]);
    }
}

class SiteTotals extends OrderTotals
{
    protected function deliveryCost(array $method, $spent)
    {
        return 123;
    }
}

class SitePayments extends StripePayments
{
    public static array $accounts = [];

    protected function client($payment)
    {
        self::$accounts[] = $payment->order->items->first()->shop_id;

        return \Laravel\Cashier\Cashier::stripe(['stripe_account' => 'acct_shop']);
    }
}

class SiteConfirmation extends Confirmation
{
}

/**
 * Everything the guide says a site can change, done as a site would.
 */
class ExtendingTest extends CommerceTestCase
{
    /** Views are found once for each test, so a site's own must be there before the page is asked for */
    private function siteView(string $path, string $contents): void
    {
        File::ensureDirectoryExists(dirname(resource_path('views/'.$path)));
        File::put(resource_path('views/'.$path.'.blade.php'), $contents);
        view()->getFinder()->flush();

        // As a site starts with the directory there
        view()->prependNamespace('nina', resource_path('views/vendor/nina'));
    }

    protected function tearDown(): void
    {
        foreach (['vendor/nina', 'basket', 'checkout', 'order', 'email'] as $directory) {
            File::deleteDirectory(resource_path('views/'.$directory));
        }

        parent::tearDown();
    }

    public static function pages(): array
    {
        return [
            'basket' => ['basket/index', '/basket'],
            'checkout' => ['checkout/index', '/checkout'],
            'orders' => ['order/index', '/order'],
        ];
    }

    #[DataProvider('pages')]
    public function test_a_site_can_replace_a_page(string $view, string $address): void
    {
        $this->siteView($view, 'The site\'s own page');
        $this->actingAs($this->user());
        $this->addToBasket($this->product());

        $this->get($address)->assertOk()->assertSee('The site\'s own page', false);
    }

    public function test_a_site_can_replace_the_order_page(): void
    {
        $this->siteView('order/show', 'Own page for {{ $order->reference }}');
        $order = $this->paidOrder();

        $this->get($order->url)->assertSee('Own page for '.$order->reference);
    }

    public static function parts(): array
    {
        return array_map(fn ($part) => [$part], [
            'basket/item', 'basket/voucher', 'checkout/totals', 'checkout/customer', 'checkout/address', 'checkout/delivery', 'checkout/extra', 'checkout/summary',
            'order/status', 'order/details', 'order/addresses', 'order/extra', 'common/embed/currency', 'common/nav/basket', 'common/nav/currency',
            'common/embed/product/buy', 'common/embed/product/price', 'common/embed/product/option/select',
        ]);
    }

    #[DataProvider('parts')]
    public function test_a_site_can_replace_one_part_of_a_page(string $view): void
    {
        $this->siteView('vendor/nina/'.$view, 'The site\'s own part');
        $product = $this->product();
        $option = $this->option($product);
        $this->addToBasket($product, 1, $option);
        $pages = $this->get('/product/'.$product->reference)->getContent().$this->get('/basket')->getContent().$this->get('/checkout')->getContent();
        $this->checkout();

        $this->assertStringContainsString('The site\'s own part', $pages.$this->get(Order::first()->url)->getContent());
    }

    public static function emails(): array
    {
        return [['email/order/confirmation'], ['vendor/nina/email/order/confirmation'], ['vendor/nina/email/order/items']];
    }

    #[DataProvider('emails')]
    public function test_a_site_can_replace_an_email(string $view): void
    {
        $this->siteView($view, 'The site\'s own words');
        $order = $this->placedOrder();

        $this->assertStringContainsString('The site\'s own words', (string) (new Confirmation($order))->toMail($order)->render());
    }

    public function test_a_site_can_replace_the_administrators_email(): void
    {
        $this->siteView('email/order/admin', 'Pack {{ $order->reference }}');
        $order = $this->placedOrder();

        $this->assertStringContainsString('Pack '.$order->reference, (string) (new \MrJohnMain\Nina\Notifications\Admin\Order($order))->toMail($this->user())->render());
    }

    public function test_a_site_can_send_its_own_notification_or_none(): void
    {
        config(['nina.commerce.notifications.confirmation' => SiteConfirmation::class, 'nina.commerce.notifications.shipped' => null]);
        $order = $this->paidOrder();
        app(Checkout::class)->ship($order);

        Notification::assertSentTo($order, SiteConfirmation::class);
        Notification::assertNotSentTo($order, Shipped::class);
    }

    public function test_a_site_can_ask_for_more_at_the_checkout(): void
    {
        $this->siteView('vendor/nina/checkout/extra', '<input name="notes">');
        $this->app->bind(CheckoutRequest::class, SiteCheckoutRequest::class);
        $this->addToBasket($this->product());
        $this->get('/checkout')->assertSee('<input name="notes">', false);

        $this->checkout()->assertSessionHasErrors('notes');
        $this->checkout(['notes' => 'Leave it in the shed'])->assertSessionHasNoErrors();

        $this->assertSame('Leave it in the shed', Order::first()->telephone);
    }

    public function test_a_site_can_work_out_delivery_itself(): void
    {
        config(['nina.commerce.delivery' => ['post' => ['name' => 'Post', 'cost' => 5]]]);
        $this->app->bind(OrderTotals::class, SiteTotals::class);
        $this->addToBasket($this->product());
        $this->checkout(['delivery_method' => 'post']);

        $this->assertEquals(1.23, Order::first()->delivery);
    }

    public function test_a_site_can_choose_the_stripe_account(): void
    {
        $this->app->bind(StripePayments::class, SitePayments::class);
        $shop = \MrJohnMain\Nina\Models\Shop::create(['name' => 'Market', 'reference' => 'market', 'active' => true]);
        $order = $this->paidOrder($this->product(['shop_id' => $shop->id]));
        app(Checkout::class)->refund($this->payment($order));

        $this->assertSame([$shop->id], array_unique(SitePayments::$accounts));

        foreach ($this->stripe->requests as $request) {
            $this->assertContains('Stripe-Account: acct_shop', $request['headers']);
        }
    }

    public function test_a_site_hears_about_everything_that_happens(): void
    {
        $heard = [];
        Event::listen('MrJohnMain\Nina\Events\Order\*', function ($name, $payload) use (&$heard) {
            $heard[] = [class_basename($name), $payload[0]->order->reference];
        });

        $order = $this->placedOrder();
        $this->webhook('checkout.session.completed', $this->stripe->payLater('cs1'));
        $this->webhook('checkout.session.async_payment_succeeded', $this->stripe->pay('cs1'));
        app(Checkout::class)->ship($order->refresh());
        app(Checkout::class)->refund($this->payment($order), 5);
        $other = $this->paidOrder();
        app(Checkout::class)->cancel($other);

        $this->assertSame([
            ['Processing', $order->reference], ['Paid', $order->reference], ['Shipped', $order->reference], ['Refunded', $order->reference],
            ['Paid', $other->reference], ['Cancelled', $other->reference],
        ], $heard);
    }

    public function test_a_mistake_in_a_sites_listener_does_not_lose_the_payment(): void
    {
        Exceptions::fake();
        Event::listen(Events\Paid::class, fn () => throw new \LogicException('The site\'s mistake'));

        $this->assertSame('Paid', $this->paidOrder()->status);
        Exceptions::assertReported(\LogicException::class);
    }
}
