<?php

namespace MrJohnMain\Nina\Tests\Feature\Commerce;

use Illuminate\Contracts\Notifications\Dispatcher;
use Illuminate\Notifications\ChannelManager;
use Illuminate\Support\Facades\Notification;
use MrJohnMain\Nina\Library\Checkout;
use MrJohnMain\Nina\Models\Order;
use MrJohnMain\Nina\Notifications\Order\Confirmation;
use MrJohnMain\Nina\Notifications\Order\Refunded;
use MrJohnMain\Nina\Tests\CommerceTestCase;
use Symfony\Component\Mime\Email;

/**
 * Sends every email for real, to a mailbox in memory, through the pages that cause them.
 */
class EmailTest extends CommerceTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $channels = new ChannelManager($this->app);
        Notification::swap($channels);
        $this->app->instance(Dispatcher::class, $channels);
        $this->user(['level' => self::ADMIN_LEVEL, 'name' => 'Ada Admin', 'email' => 'ada@example.invalid']);
    }

    /** @return Email[] */
    private function sent(string $to = 'sam@example.invalid'): array
    {
        return collect($this->app['mailer']->getSymfonyTransport()->messages())
            ->map(fn ($message) => $message->getOriginalMessage())
            ->filter(fn ($email) => $email->getTo()[0]->getAddress() === $to)
            ->values()->all();
    }

    private function subjects(string $to = 'sam@example.invalid'): array
    {
        return array_map(fn ($email) => $email->getSubject(), $this->sent($to));
    }

    private function fancyOrder(): Order
    {
        config(['nina.commerce.delivery' => ['post' => ['name' => 'Post', 'cost' => 5]]]);
        $this->currency();
        $this->voucher();
        $this->post('/currency', ['code' => 'EUR']);
        $hat = $this->product(['name' => 'Hat', 'vat_rate_id' => $this->vatRate(20)->id]);
        $this->addToBasket($hat, 2, $this->option($hat), $this->option($hat, [], 'Red', 'Colour'));
        $this->post('/basket/voucher', ['code' => 'SALE']);
        $this->checkout(['delivery_method' => 'post'])->assertSessionMissing('error');

        return Order::latest('id')->first();
    }

    public function test_the_confirmation_has_everything_about_the_order(): void
    {
        $order = $this->fancyOrder();
        $this->webhook('checkout.session.completed', $this->stripe->pay('cs1'));
        [$email] = $this->sent();

        $this->assertSame('Your Order '.$order->reference, $email->getSubject());

        foreach ([$email->getHtmlBody(), $email->getTextBody()] as $body) {
            $body = html_entity_decode($body);

            foreach (['Sam Buyer', 'Hat (Colour: Red, Size: Large)', '€30.00', '-€3.00', 'Post', '€6.00', '€33.00', '€4.50', '1 High Street', 'AB45 1AA', 'United Kingdom', $order->url] as $expected) {
                $this->assertStringContainsString($expected, $body);
            }
        }

        $this->assertStringContainsString('<table', $email->getHtmlBody());
    }

    public function test_the_link_in_the_email_opens_the_order(): void
    {
        $order = $this->fancyOrder();
        $this->webhook('checkout.session.completed', $this->stripe->pay('cs1'));
        preg_match('#href="([^"]+/order/[^"]+)"#', $this->sent()[0]->getHtmlBody(), $link);
        $this->flushSession();

        $this->get(html_entity_decode($link[1]))->assertOk()->assertSee($order->reference)->assertSee('€33.00');
    }

    public function test_an_administrator_is_told_what_to_send(): void
    {
        $order = $this->fancyOrder();
        $this->webhook('checkout.session.completed', $this->stripe->pay('cs1'));
        [$email] = $this->sent('ada@example.invalid');

        $this->assertSame('You Have a New Order', $email->getSubject());

        foreach (['Ada Admin', 'Sam Buyer', 'sam@example.invalid', 'Hat (Colour: Red, Size: Large)', '€33.00', route('admin.order.show', $order->id)] as $expected) {
            $this->assertStringContainsString($expected, html_entity_decode($email->getHtmlBody()));
        }

        $this->assertSame(['id' => $order->id, 'reference' => $order->reference], \MrJohnMain\Nina\Models\User::where('email', 'ada@example.invalid')->first()->notifications()->first()->data);
    }

    public function test_a_slow_payment_is_explained_and_then_confirmed(): void
    {
        $order = $this->placedOrder();
        $this->webhook('checkout.session.completed', $this->stripe->payLater('cs1'));
        $this->webhook('checkout.session.completed', $this->stripe->payLater('cs1'));
        $this->webhook('checkout.session.async_payment_succeeded', $this->stripe->pay('cs1'));

        $this->assertSame(['We Have Your Order '.$order->reference, 'Your Order '.$order->reference], $this->subjects());
        $this->assertStringContainsString('can take a few days', $this->sent()[0]->getTextBody());
    }

    public function test_a_slow_payment_that_fails_is_explained(): void
    {
        $order = $this->placedOrder();
        $this->webhook('checkout.session.completed', $this->stripe->payLater('cs1'));
        $this->webhook('checkout.session.async_payment_failed', $this->stripe->sessions['cs1']);

        $this->assertSame('Your Order '.$order->reference.' Has Been Cancelled', $this->subjects()[1]);
        $this->assertStringContainsString('you have not been charged', $this->sent()[1]->getTextBody());
        $this->get($order->url)->assertSee('you were not charged');
    }

    public function test_sending_part_refunding_and_refunding_the_rest(): void
    {
        $order = $this->paidOrder();
        $this->admin();
        $this->post(route('admin.order.ship', $order->id))->assertOk();
        $this->post(route('admin.payment.refund', $this->payment($order)->id), ['amount' => 5])->assertOk();
        // Stripe confirms that one, and then someone refunds the rest in its dashboard
        $this->webhook('charge.refunded', ['id' => 'ch_1', 'payment_intent' => 'pi_cs1', 'amount_refunded' => 500]);
        $this->webhook('charge.refunded', ['id' => 'ch_1', 'payment_intent' => 'pi_cs1', 'amount_refunded' => 2500]);

        $this->assertSame(['Your Order '.$order->reference, 'Your Order '.$order->reference.' Is on Its Way', 'A Refund for Your Order '.$order->reference, 'A Refund for Your Order '.$order->reference], $this->subjects());
        $this->assertStringContainsString('£5.00 is being returned', $this->sent()[2]->getTextBody());
        $this->assertStringContainsString('£20.00 is being returned', $this->sent()[3]->getTextBody());
    }

    public function test_cancelling_a_paid_order_sends_one_email_about_the_money(): void
    {
        $order = $this->paidOrder();
        $this->admin()->post(route('admin.order.cancel', $order->id))->assertOk();
        $this->webhook('charge.refunded', ['id' => 'ch_1', 'payment_intent' => 'pi_cs1', 'amount_refunded' => 2500]);

        $this->assertCount(2, $this->sent());
        $this->assertStringContainsString('£25.00 is being returned', $this->sent()[1]->getTextBody());
        $this->get($order->url)->assertSee('£25.00 returned to you');
    }

    public function test_giving_up_sends_nothing(): void
    {
        app(Checkout::class)->abandon($this->placedOrder());

        $this->assertSame([], $this->subjects());
    }

    public function test_what_someone_types_cannot_become_a_link(): void
    {
        $this->addToBasket($this->product());
        $this->checkout(['name' => '[Claim £50](http://evil.example) <b>now</b>']);
        $this->webhook('checkout.session.completed', $this->stripe->pay('cs1'));

        foreach ([$this->sent()[0], $this->sent('ada@example.invalid')[0]] as $email) {
            $this->assertStringNotContainsString('href="http://evil.example', $email->getHtmlBody());
            $this->assertStringNotContainsString('<b>now', $email->getHtmlBody());
            $this->assertStringContainsString('[Claim £50](http://evil.example) <b>now</b>', $email->getTextBody());
        }
    }

    public function test_they_survive_waiting_in_a_queue(): void
    {
        $order = $this->fancyOrder();

        foreach ([new Confirmation($order), new Refunded($order, 5.0)] as $notification) {
            $queued = unserialize(serialize($notification));

            $this->assertStringContainsString($order->reference, (string) $queued->toMail($order)->subject);
            $this->assertStringContainsString('Sam Buyer', (string) $queued->toMail($order)->render());
        }
    }
}
