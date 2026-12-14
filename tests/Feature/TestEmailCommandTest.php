<?php

namespace MrJohnMain\Nina\Tests\Feature;

use Illuminate\Notifications\AnonymousNotifiable;
use Illuminate\Support\Facades\Notification;
use MrJohnMain\Nina\Notifications\TestEmail;
use MrJohnMain\Nina\Tests\FeatureTestCase;

/**
 * php artisan nina:test-email, for checking a site's mail settings
 */
class TestEmailCommandTest extends FeatureTestCase
{
    public function test_it_emails_whoever_is_notified(): void
    {
        Notification::fake();
        $admin = $this->user(['level' => 2]);

        $this->artisan('nina:test-email')->expectsOutputToContain($admin->email)->assertExitCode(0);

        Notification::assertSentTo($admin, TestEmail::class);
    }

    public function test_it_emails_an_address_it_is_given(): void
    {
        Notification::fake();

        $this->artisan('nina:test-email', ['email' => 'someone@example.invalid'])->assertExitCode(0);

        Notification::assertSentTo(new AnonymousNotifiable(), TestEmail::class, fn($notification, $channels, $notifiable) => $notifiable->routes['mail'] === 'someone@example.invalid');
    }

    public function test_it_says_when_there_is_nobody_to_email(): void
    {
        Notification::fake();

        $this->artisan('nina:test-email')->expectsOutputToContain('nobody')->assertExitCode(1);

        Notification::assertNothingSent();
    }

    public function test_it_refuses_something_that_is_not_an_address(): void
    {
        $this->artisan('nina:test-email', ['email' => 'not an address'])->assertExitCode(1);
    }
}
