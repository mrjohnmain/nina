<?php

namespace MrJohnMain\Nina\Tests\Feature;

use Illuminate\Support\Facades\Notification;
use MrJohnMain\Nina\Library\Widget;
use MrJohnMain\Nina\Models\NewsletterSubscriber;
use MrJohnMain\Nina\Notifications\Widget\NewsletterConfirmation;
use MrJohnMain\Nina\Tests\FeatureTestCase;

/**
 * Signing up with Widget::newsletter(), confirming by email, leaving, and the list in the admin area
 */
class NewsletterTest extends FeatureTestCase
{
    private const CHECK = 'Thank you. Please check your email and confirm, and you will be on the list.';

    protected function setUp(): void
    {
        parent::setUp();

        Notification::fake();
    }

    private function signUp(string $email = 'ada@example.com', string $list = '', array $more = [])
    {
        return $this->postJson('/widget/newsletter'.($list ? '/'.$list : ''), $more + ['email' => $email]);
    }

    private function subscriber(array $attributes = []): NewsletterSubscriber
    {
        return NewsletterSubscriber::create($attributes + ['email' => 'ada@example.com', 'list' => 'default', 'token' => str_repeat('a', 64)]);
    }

    // Signing up

    public function test_the_widget_draws_a_form_for_its_list(): void
    {
        $this->assertStringContainsString('action="'.url('/widget/newsletter/events').'"', Widget::newsletter('Events'));
    }

    public function test_the_widget_needs_the_component(): void
    {
        config(['nina.components.newsletter' => false]);

        $this->assertFalse(Widget::newsletter());
    }

    public function test_signing_up_waits_for_confirmation(): void
    {
        $this->signUp()->assertOk()->assertJsonPath('message', self::CHECK);

        $this->assertSame('pending', NewsletterSubscriber::sole()->status);
    }

    public function test_signing_up_emails_a_link_to_confirm(): void
    {
        $this->signUp();
        $token = NewsletterSubscriber::sole()->token;

        Notification::assertSentOnDemand(NewsletterConfirmation::class, fn ($notification, $channels, $notifiable) => $notifiable->routes['mail'] === 'ada@example.com' && $notification->toMail(null)->actionUrl === url("/newsletter/$token/confirm"));
    }

    public function test_addresses_are_kept_in_lower_case(): void
    {
        $this->signUp('Ada@Example.com');

        $this->assertSame('ada@example.com', NewsletterSubscriber::sole()->email);
    }

    public function test_each_list_is_separate(): void
    {
        $this->signUp();
        $this->signUp('ada@example.com', 'events');

        $this->assertSame(['default', 'events'], NewsletterSubscriber::orderBy('list')->pluck('list')->all());
    }

    public function test_someone_already_subscribed_is_told_the_same_and_sent_nothing(): void
    {
        $this->subscriber(['confirmed_at' => now()]);

        $this->signUp()->assertOk()->assertJsonPath('message', self::CHECK);
        Notification::assertNothingSent();
    }

    public function test_signing_up_again_straight_away_sends_nothing_more(): void
    {
        $this->signUp();
        $this->signUp();

        Notification::assertSentOnDemandTimes(NewsletterConfirmation::class, 1);
    }

    public function test_signing_up_again_later_sends_another_email(): void
    {
        $this->signUp();
        $this->travel(11)->minutes();

        $this->signUp();

        Notification::assertSentOnDemandTimes(NewsletterConfirmation::class, 2);
    }

    public function test_someone_who_left_can_sign_up_again(): void
    {
        $this->subscriber(['confirmed_at' => now()->subYear(), 'unsubscribed_at' => now()->subMonth()]);

        $this->signUp();

        $this->assertSame('pending', NewsletterSubscriber::sole()->status);
    }

    public function test_an_address_is_needed(): void
    {
        $this->signUp('not an address')->assertUnprocessable()->assertJsonValidationErrors('email');
    }

    public function test_the_honeypot_signs_nobody_up(): void
    {
        $this->signUp('ada@example.com', '', ['hny' => 'spam'])->assertOk()->assertJsonPath('message', self::CHECK);

        $this->assertSame(0, NewsletterSubscriber::count());
    }

    public function test_a_captcha_is_needed_when_turned_on(): void
    {
        config(['nina.widgets.captcha' => true]);

        $this->signUp()->assertUnprocessable()->assertJsonValidationErrors('g-recaptcha-response');
    }

    // Confirming and leaving

    public function test_opening_the_link_asks_before_confirming(): void
    {
        $this->subscriber();

        $this->get('/newsletter/'.str_repeat('a', 64).'/confirm')->assertOk()->assertSee('should get the newsletter');
        $this->assertSame('pending', NewsletterSubscriber::sole()->status);
    }

    public function test_pressing_the_button_confirms(): void
    {
        $this->subscriber();

        $this->post('/newsletter/'.str_repeat('a', 64).'/confirm')->assertOk()->assertSee('You are on the list');
        $this->assertSame('subscribed', NewsletterSubscriber::sole()->status);
    }

    public function test_confirming_after_leaving_does_not_resubscribe(): void
    {
        $this->subscriber(['unsubscribed_at' => now()]);

        $this->post('/newsletter/'.str_repeat('a', 64).'/confirm');

        $this->assertSame('unsubscribed', NewsletterSubscriber::sole()->status);
    }

    public function test_opening_the_leaving_link_asks_first(): void
    {
        $this->subscriber(['confirmed_at' => now()]);

        $this->get('/newsletter/'.str_repeat('a', 64).'/unsubscribe')->assertOk()->assertSee('stop ada@example.com');
        $this->assertSame('subscribed', NewsletterSubscriber::sole()->status);
    }

    public function test_pressing_the_button_leaves(): void
    {
        $this->subscriber(['confirmed_at' => now()]);

        $this->post('/newsletter/'.str_repeat('a', 64).'/unsubscribe')->assertOk()->assertSee('You have left the newsletter');
        $this->assertSame('unsubscribed', NewsletterSubscriber::sole()->status);
    }

    public function test_an_unknown_link_is_not_found(): void
    {
        $this->subscriber();

        $this->post('/newsletter/'.str_repeat('b', 64).'/confirm')->assertNotFound();
    }

    // The admin area

    public function test_the_admin_list_shows_everyone_with_their_status(): void
    {
        $this->subscriber(['confirmed_at' => now()]);
        $this->subscriber(['email' => 'bob@example.com', 'token' => str_repeat('b', 64)]);

        $this->actingAs($this->user(['level' => 4]))->assertPanelSees('/admin/newsletter-subscriber', ['ada@example.com', 'Subscribed', 'bob@example.com', 'Waiting to confirm']);
    }

    public function test_the_admin_list_can_show_only_those_subscribed(): void
    {
        $this->subscriber(['confirmed_at' => now()]);
        $this->subscriber(['email' => 'bob@example.com', 'token' => str_repeat('b', 64)]);

        $this->actingAs($this->user(['level' => 4]))->assertPanelSees('/admin/newsletter-subscriber?filter=subscribed', ['ada@example.com'], ['bob@example.com']);
    }

    public function test_the_download_has_those_subscribed_with_their_leaving_links(): void
    {
        $this->subscriber(['confirmed_at' => now()]);
        $this->subscriber(['email' => 'bob@example.com', 'token' => str_repeat('b', 64)]);

        $csv = $this->actingAs($this->user(['level' => 4]))->get('/admin/newsletter-subscriber/export')->assertOk()->streamedContent();

        $this->assertSame("email,list,confirmed_at,unsubscribe_url\nada@example.com,default,".NewsletterSubscriber::first()->confirmed_at->toIso8601String().','.url('/newsletter/'.str_repeat('a', 64).'/unsubscribe')."\n", $csv);
    }

    public function test_an_admin_can_delete_someone(): void
    {
        $ada = $this->subscriber();

        $this->actingAs($this->user(['level' => 4]))->delete('/admin/newsletter-subscriber/'.$ada->id)->assertRedirect();
        $this->assertSame(0, NewsletterSubscriber::count());
    }

    public function test_the_admin_list_is_not_for_authors(): void
    {
        $this->actingAs($this->user(['level' => 1]))->get('/admin/newsletter-subscriber/export')->assertRedirect();
    }

    // Found in review

    public function test_the_download_cannot_carry_spreadsheet_formulas(): void
    {
        $this->subscriber(['email' => '=1+2@example.com', 'confirmed_at' => now()]);

        $csv = $this->actingAs($this->user(['level' => 4]))->get('/admin/newsletter-subscriber/export')->streamedContent();

        $this->assertStringContainsString("\n'=1+2@example.com,", $csv);
    }

    public function test_signing_up_at_the_same_moment_twice_says_the_same(): void
    {
        // Someone else's sign-up lands between looking for the address and saving it
        NewsletterSubscriber::creating(function ($subscriber) {
            NewsletterSubscriber::flushEventListeners();
            NewsletterSubscriber::create(['email' => $subscriber->email, 'list' => $subscriber->list, 'token' => str_repeat('c', 64)]);
        });

        $this->signUp()->assertOk()->assertJsonPath('message', self::CHECK);
    }

    public function test_asking_again_keeps_the_first_emails_link_working(): void
    {
        $this->signUp();
        $first = NewsletterSubscriber::sole()->token;
        $this->travel(11)->minutes();

        $this->signUp();

        $this->assertSame($first, NewsletterSubscriber::sole()->token);
    }
}
