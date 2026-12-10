<?php

namespace MrJohnMain\Nina\Tests\Feature;

use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use MrJohnMain\Nina\Http\Middleware\TrustHosts;
use MrJohnMain\Nina\Tests\FeatureTestCase;

class RequestSafetyTest extends FeatureTestCase
{
    /** Each of these changes something, and a GET can be triggered from another site. */
    public function test_actions_that_change_things_cannot_be_triggered_by_a_get(): void
    {
        $names = [
            'logout', 'help.close', 'help.reopen', 'admin.help.close', 'admin.help.reopen', 'admin.search.clear', 'admin.category.resync',
            'admin.registration-token.resend', 'admin.form.field.sort', 'admin.form.response.release', 'admin.form.response.resend',
            'admin.order.ship', 'admin.order.charge', 'admin.order.cancel', 'admin.order.payment.refund', 'admin.payment.charge', 'admin.payment.refund',
        ];

        $reachable = array_values(array_filter($names, fn ($name) => in_array('GET', Route::getRoutes()->getByName($name)?->methods() ?? ['GET'])));

        $this->assertSame([], $reachable);
    }

    public function test_logout_cannot_be_triggered_by_a_get(): void
    {
        $this->actingAs($this->user());

        $this->get('/logout')->assertMethodNotAllowed();
    }

    public function test_refunding_a_payment_refunds_it(): void
    {
        $this->assertStringEndsWith('PaymentController@refund', Route::getRoutes()->getByName('admin.payment.refund')->getActionName());
    }

    public function test_refunding_an_order_payment_refunds_it(): void
    {
        $this->assertStringEndsWith('PaymentController@refund', Route::getRoutes()->getByName('admin.order.payment.refund')->getActionName());
    }

    private function profileChange(array $values)
    {
        $user = $this->user(['name' => 'Test User', 'email' => 'owner@example.invalid']);

        return [$user, $this->actingAs($user)
            ->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class)
            ->putJson('/user/update', array_merge(['name' => 'Test User', 'email' => 'owner@example.invalid'], $values))];
    }

    public function test_changing_your_email_needs_your_current_password(): void
    {
        [$user] = $this->profileChange(['email' => 'attacker@example.invalid']);

        $this->assertSame('owner@example.invalid', $user->fresh()->email);
    }

    public function test_changing_your_password_needs_your_current_password(): void
    {
        [$user] = $this->profileChange(['password' => 'A-New-Password-1', 'password_confirmation' => 'A-New-Password-1']);

        $this->assertFalse(Hash::check('A-New-Password-1', $user->fresh()->password));
    }

    public function test_the_wrong_current_password_is_refused(): void
    {
        [$user] = $this->profileChange(['email' => 'attacker@example.invalid', 'current_password' => 'wrong']);

        $this->assertSame('owner@example.invalid', $user->fresh()->email);
    }

    public function test_the_right_current_password_allows_a_change(): void
    {
        [$user] = $this->profileChange(['email' => 'new@example.invalid', 'current_password' => 'correct-password']);

        $this->assertSame('new@example.invalid', $user->fresh()->email);
    }

    public function test_changing_only_your_name_needs_no_password(): void
    {
        [$user] = $this->profileChange(['name' => 'Bob']);

        $this->assertSame('Bob', $user->fresh()->name);
    }

    public function test_password_reset_requests_are_throttled(): void
    {
        $client = $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class);

        foreach (range(1, 5) as $attempt) {
            $client->post('/password/email', ['email' => 'someone@example.invalid']);
        }

        $client->post('/password/email', ['email' => 'someone@example.invalid'])->assertTooManyRequests();
    }

    public function test_password_resets_are_throttled(): void
    {
        $client = $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class);
        $values = ['token' => 'x', 'email' => 'someone@example.invalid', 'password' => 'A-New-Password-1', 'password_confirmation' => 'A-New-Password-1'];

        foreach (range(1, 5) as $attempt) {
            $client->post('/password/reset', $values);
        }

        $client->post('/password/reset', $values)->assertTooManyRequests();
    }

    public function test_public_form_submissions_are_throttled(): void
    {
        $client = $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class);

        foreach (range(1, 10) as $attempt) {
            $client->post('/widget/form/1');
        }

        $client->post('/widget/form/1')->assertTooManyRequests();
    }

    public function test_only_the_sites_own_host_is_trusted_by_default(): void
    {
        config(['app.url' => 'https://example.com']);

        $this->assertSame(['^(.+\.)?example\.com$'], (new TrustHosts($this->app))->hosts());
    }

    public function test_a_site_can_trust_other_hosts(): void
    {
        config(['app.url' => 'https://example.com', 'nina.security.trusted-hosts' => ['^other\.example$']]);

        $this->assertContains('^other\.example$', (new TrustHosts($this->app))->hosts());
    }

    public function test_host_checking_is_part_of_every_request(): void
    {
        $this->assertTrue($this->app->make(\Illuminate\Contracts\Http\Kernel::class)->hasMiddleware(TrustHosts::class));
    }
}
