<?php

namespace MrJohnMain\Nina\Tests\Feature\Commerce;

use MrJohnMain\Nina\Models\Order;
use MrJohnMain\Nina\Models\Voucher;
use MrJohnMain\Nina\Tests\CommerceTestCase;
use PHPUnit\Framework\Attributes\DataProvider;

class VoucherTest extends CommerceTestCase
{
    public function test_a_code_takes_money_off_however_it_is_typed(): void
    {
        $this->voucher();
        $this->addToBasket($this->product(), 2);

        $this->post('/basket/voucher', ['code' => ' sale '])->assertRedirect('/basket')->assertSessionMissing('error');

        $this->get('/basket')->assertSee('Voucher SALE, 10% off')->assertSee('-£2.50')->assertSee('£22.50');
    }

    public function test_a_fixed_amount_is_never_more_than_is_spent(): void
    {
        $this->assertSame(500, $this->voucher(['value' => 20, 'percentage' => false])->discountOn(500, \MrJohnMain\Nina\Models\Currency::main()));
    }

    public function test_a_fixed_amount_is_described(): void
    {
        $this->assertSame('£20.00 off', $this->voucher(['value' => 20, 'percentage' => false])->summary());
    }

    public static function unusable(): array
    {
        return [
            'inactive' => [['active' => false]],
            'not started' => [['start_at' => '2037-01-01']],
            'finished' => [['end_at' => '2020-01-01']],
            'used up' => [['max_uses' => 1, 'uses' => 1]],
        ];
    }

    #[DataProvider('unusable')]
    public function test_a_code_that_cannot_be_used_is_refused(array $attributes): void
    {
        $this->voucher($attributes);
        $this->addToBasket($this->product());

        $this->post('/basket/voucher', ['code' => 'SALE'])->assertSessionHas('error', 'That voucher cannot be used.');
    }

    public function test_an_unknown_code_is_refused(): void
    {
        $this->addToBasket($this->product());

        $this->post('/basket/voucher', ['code' => 'NONSENSE'])->assertSessionHas('error', 'That voucher cannot be used.');
    }

    public function test_a_code_needs_a_basket(): void
    {
        $this->voucher();

        $this->post('/basket/voucher', ['code' => 'SALE'])->assertSessionHas('error');
    }

    public function test_codes_cannot_be_guessed_quickly(): void
    {
        foreach (range(1, 10) as $attempt) {
            $this->post('/basket/voucher', ['code' => 'GUESS'.$attempt]);
        }

        $this->post('/basket/voucher', ['code' => 'GUESS'])->assertStatus(429);
    }

    public function test_a_voucher_can_be_removed(): void
    {
        $this->voucher();
        $this->addToBasket($this->product());
        $this->post('/basket/voucher', ['code' => 'SALE']);

        $this->delete('/basket/voucher')->assertRedirect('/basket');

        $this->assertNull($this->basket()->voucher_id);
    }

    public function test_one_that_has_since_ended_stops_the_order(): void
    {
        $voucher = $this->voucher();
        $this->addToBasket($this->product());
        $this->post('/basket/voucher', ['code' => 'SALE']);
        $voucher->update(['active' => false]);

        $this->get('/basket')->assertSee('That voucher can no longer be used.')->assertDontSee('Discount');
        $this->checkout()->assertSessionHas('error', 'That voucher can no longer be used.');
    }

    public function test_an_order_counts_as_a_use(): void
    {
        $voucher = $this->voucher(['max_uses' => 1]);
        $this->addToBasket($this->product());
        $this->post('/basket/voucher', ['code' => 'SALE']);
        $this->checkout();

        $this->assertSame([1, 'SALE'], [$voucher->fresh()->uses, Order::first()->voucher->reference]);
    }

    public function test_an_order_given_up_on_gives_the_use_back(): void
    {
        $voucher = $this->voucher(['max_uses' => 1]);
        $this->addToBasket($this->product());
        $this->post('/basket/voucher', ['code' => 'SALE']);
        $this->checkout();

        $this->webhook('checkout.session.expired', ['id' => 'cs1', 'status' => 'expired', 'payment_status' => 'unpaid'])->assertOk();

        $this->assertSame(0, $voucher->fresh()->uses);
    }

    public function test_stripe_is_given_a_discount_for_that_order_alone(): void
    {
        $this->voucher();
        $this->addToBasket($this->product(), 2);
        $this->post('/basket/voucher', ['code' => 'SALE']);
        $this->checkout();

        $this->assertSame([250, 'gbp', 1], [$this->stripe->sent('coupons')[0]['params']['amount_off'], $this->stripe->sent('coupons')[0]['params']['currency'], $this->stripe->sent('coupons')[0]['params']['max_redemptions']]);
        $this->assertSame([['coupon' => 'coupon_test']], $this->stripe->sent('checkout/sessions')[0]['params']['discounts']);
    }

    public function test_an_order_with_nothing_to_pay_does_not_go_to_stripe(): void
    {
        $this->voucher(['value' => 100]);
        $this->addToBasket($this->product());
        $this->post('/basket/voucher', ['code' => 'SALE']);

        $this->checkout()->assertRedirect(Order::first()->url);

        $this->assertSame([], $this->stripe->requests);
        $this->assertSame('Paid', Order::first()->status);
    }

    public function test_the_last_use_cannot_be_taken_twice(): void
    {
        $voucher = $this->voucher(['max_uses' => 1]);
        $this->addToBasket($this->product());
        $this->post('/basket/voucher', ['code' => 'SALE']);

        // Someone else uses it after the basket has been checked, and before it is counted
        Order::created(fn () => Voucher::whereKey($voucher->id)->update(['uses' => 1]));

        $this->checkout()->assertSessionHas('error', 'That voucher has just been used for the last time.');
        $this->assertSame(0, Order::count());
    }

    public function test_a_voucher_lists_its_orders(): void
    {
        $voucher = $this->voucher();
        $this->addToBasket($this->product());
        $this->post('/basket/voucher', ['code' => 'SALE']);
        $this->checkout();

        $this->assertSame(1, $voucher->orders()->count());
    }

    public function test_an_order_still_names_a_deleted_voucher(): void
    {
        $voucher = $this->voucher();
        $this->addToBasket($this->product());
        $this->post('/basket/voucher', ['code' => 'SALE']);
        $this->checkout();
        $voucher->delete();

        $this->get(Order::first()->url)->assertOk()->assertSee('Discount (SALE)');
    }
}
