<?php

namespace MrJohnMain\Nina\Tests\Feature;

use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;
use MrJohnMain\Nina\Library\Image;
use MrJohnMain\Nina\Library\Util;
use MrJohnMain\Nina\Models\Page;
use MrJohnMain\Nina\Models\Help;
use MrJohnMain\Nina\Notifications\User\Password;
use MrJohnMain\Nina\Tests\FeatureTestCase;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class SecurityTest extends FeatureTestCase
{
    private function unclaimedUser(array $attributes = [])
    {
        $user = $this->user($attributes);
        $user->forceFill(['password' => null])->saveQuietly();

        return $user;
    }

    private function setPayload($user): array
    {
        return ['email' => $user->email, 'password' => 'A-Long-Password-1', 'password_confirmation' => 'A-Long-Password-1'];
    }

    public function test_an_unsigned_password_link_is_refused(): void
    {
        $user = $this->unclaimedUser();

        $this->get('/password/'.$user->id.'/set')->assertForbidden();
    }

    public function test_an_unsigned_password_submission_cannot_claim_an_account(): void
    {
        $user = $this->unclaimedUser(['level' => 4]);

        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class)
            ->post('/password/'.$user->id.'/do-set', $this->setPayload($user))
            ->assertForbidden();

        $this->assertGuest();
        $this->assertNull($user->fresh()->password);
    }

    public function test_an_expired_password_link_is_refused(): void
    {
        $user = $this->unclaimedUser();
        $url = URL::temporarySignedRoute('password.set', now()->subMinute(), [$user->id]);

        $this->get($url)->assertForbidden();
    }

    public function test_the_emailed_password_link_opens_the_form(): void
    {
        $user = $this->unclaimedUser();
        $mail = (new Password())->toMail($user);

        $this->get($mail->actionUrl)->assertOk();
    }

    public function test_a_signed_submission_sets_the_password(): void
    {
        $user = $this->unclaimedUser();
        $url = URL::temporarySignedRoute('password.do-set', now()->addHour(), [$user->id]);

        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class)
            ->post($url, $this->setPayload($user))
            ->assertRedirect();

        $this->assertAuthenticatedAs($user->fresh());
        $this->assertNotNull($user->fresh()->password);
    }

    public function test_a_deactivated_account_cannot_be_claimed(): void
    {
        $user = $this->unclaimedUser(['active' => false]);
        $url = URL::temporarySignedRoute('password.do-set', now()->addHour(), [$user->id]);

        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class)
            ->post($url, $this->setPayload($user));

        $this->assertGuest();
    }

    public function test_saving_a_user_with_a_blank_password_keeps_the_password(): void
    {
        $admin = $this->user(['level' => 3]);
        $target = $this->user(['password' => 'existing-hash']);

        $this->actingAs($admin)
            ->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class)
            ->put('/admin/user/'.$target->id, ['id' => $target->id, 'name' => 'Updated Name', 'email' => $target->email, 'password' => '', 'password_confirmation' => ''])
            ->assertRedirect()->assertSessionHasNoErrors();

        $this->assertSame('Updated Name', $target->fresh()->name);
        $this->assertSame('existing-hash', $target->fresh()->password);
    }

    public function test_an_admin_cannot_raise_a_user_above_their_own_level(): void
    {
        $admin = $this->user(['level' => 2]);

        $this->actingAs($admin)
            ->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class)
            ->putJson('/admin/user/'.$admin->id, ['id' => $admin->id, 'name' => 'Admin Person', 'email' => $admin->email, 'level' => 4]);

        $this->assertSame(2, (int) $admin->fresh()->level);
    }

    public function test_an_admin_cannot_create_a_user_above_their_own_level(): void
    {
        $admin = $this->user(['level' => 2]);

        $this->actingAs($admin)
            ->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class)
            ->postJson('/admin/user', ['name' => 'Raised Person', 'email' => 'raised@example.invalid', 'level' => 4]);

        $this->assertNull(\MrJohnMain\Nina\Models\User::where('email', 'raised@example.invalid')->where('level', '>', 2)->first());
    }

    public function test_an_invitation_cannot_grant_more_than_the_senders_level(): void
    {
        $admin = $this->user(['level' => 2]);

        $this->actingAs($admin)
            ->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class)
            ->postJson('/admin/registration-token', ['email' => 'invited@example.invalid', 'level' => 4, 'expires_at' => '2030-01-01'])->assertJsonValidationErrors('level');

        $this->assertSame(0, \MrJohnMain\Nina\Models\RegistrationToken::where('level', '>', 2)->count());
    }

    public function test_registration_references_cannot_be_guessed(): void
    {
        $token = \MrJohnMain\Nina\Models\RegistrationToken::create(['email' => 'invited@example.invalid']);

        $this->assertGreaterThanOrEqual(40, strlen($token->reference));
    }

    public function test_an_admin_form_cannot_write_protected_user_columns(): void
    {
        $admin = $this->user(['level' => 3]);
        $target = $this->user();

        $this->actingAs($admin)
            ->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class)
            ->put('/admin/user/'.$target->id, ['id' => $target->id, 'name' => 'Updated Name', 'email' => $target->email, 'remember_token' => 'planted']);

        $this->assertNotSame('planted', $target->fresh()->remember_token);
    }

    public function test_plain_text_parsing_escapes_markup(): void
    {
        $this->assertStringNotContainsString('<img', Util::parsePlainText('<img src=x onerror=alert(1)>'));
    }

    public function test_plain_text_parsing_keeps_formatting(): void
    {
        $this->assertSame("<strong>Bold</strong> and <i>its</i> don't", Util::parsePlainText("**Bold** and ''its'' don't", false));
    }

    public function test_plain_text_parsing_cannot_break_out_of_a_link(): void
    {
        $this->assertStringNotContainsString('" onmouseover', Util::parsePlainText('https://example.com/a?b=" onmouseover="alert(1)'));
    }

    public function test_help_tickets_render_as_escaped_text(): void
    {
        $help = new Help(['content' => '<img src=x onerror=alert(1)>']);

        $this->assertStringNotContainsString('<img', $help->content_parsed);
    }

    public function test_cms_content_keeps_rich_markup(): void
    {
        $page = new Page();
        $page->content = '<figure class="wide"><img src="https://example.com/a.jpg" alt="A" style="width: 50%"><figcaption>Caption</figcaption></figure><iframe src="https://www.youtube.com/embed/x" width="560" height="315" allowfullscreen></iframe><table><tr><td colspan="2">Cell</td></tr></table>';

        foreach (['class="wide"', '<figcaption>', 'style="width: 50%"', '<iframe', 'youtube.com/embed/x', 'colspan="2"'] as $kept) {
            $this->assertStringContainsString($kept, $page->content);
        }
    }

    public function test_cms_content_loses_scripts_when_saved(): void
    {
        $page = new Page();
        $page->content = '<p onclick="alert(1)">Text</p><script>alert(2)</script><a href="javascript:alert(3)">Link</a><iframe src="javascript:alert(4)"></iframe>';

        foreach (['onclick', '<script', 'javascript:'] as $removed) {
            $this->assertStringNotContainsString($removed, $page->content);
        }
    }

    public function test_plain_text_content_is_left_as_written(): void
    {
        $page = new Page();
        $page->abstract = "Fish & chips ''today'' ++now++ a@b.com";

        $this->assertSame("Fish & chips ''today'' ++now++ a@b.com", $page->abstract);
    }

    public function test_formatting_shortcuts_survive_alongside_markup(): void
    {
        $page = new Page();
        $page->content = "<p>''today'' ++now++</p>";

        $this->assertSame("<p>''today'' ++now++</p>", $page->content);
    }

    public function test_long_cms_content_is_not_truncated(): void
    {
        $page = new Page();
        $page->content = '<p>'.str_repeat('a', 100000).'</p>';

        $this->assertStringContainsString(str_repeat('a', 100000), $page->content);
    }

    public function test_oversized_image_requests_are_refused(): void
    {
        $this->expectException(NotFoundHttpException::class);

        Image::render(new \MrJohnMain\Nina\Models\Image(), 'pad', ['width' => 100000, 'height' => 100000]);
    }

    public function test_non_numeric_image_sizes_are_refused(): void
    {
        $this->expectException(NotFoundHttpException::class);

        Image::render(new \MrJohnMain\Nina\Models\Image(), 'width', ['width' => '100x']);
    }

    public function test_image_deletion_cannot_escape_its_directory(): void
    {
        $page = new Page(['name' => 'Page']);
        $page->id = 1;
        $page->identifier = 'page-identifier';
        $victim = tempnam(sys_get_temp_dir(), 'nina');
        config(['nina.path.image.upload.page' => sys_get_temp_dir().'/nina-uploads-'.uniqid()]);
        mkdir(config('nina.path.image.upload.page'));
        $relative = '../'.basename($victim);

        $page->saveImages(new \Illuminate\Http\Request(['image-page-delete' => [$page->identifier => [$relative]]]));

        $this->assertFileExists($victim);
        unlink($victim);
    }

    public function test_ajax_login_does_not_reveal_whether_an_id_and_email_match(): void
    {
        $user = $this->user();
        $client = $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class);

        $wrongEmail = $client->postJson('/ajax/login', ['user_id' => $user->id, 'email' => 'other@example.invalid', 'password' => 'x'])->getContent();
        $wrongPassword = $client->postJson('/ajax/login', ['user_id' => $user->id, 'email' => $user->email, 'password' => 'x'])->getContent();

        $this->assertSame($wrongPassword, $wrongEmail);
    }

    public function test_ajax_login_is_throttled(): void
    {
        $user = $this->user();
        $client = $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class);

        foreach (range(1, 5) as $attempt) {
            $client->postJson('/ajax/login', ['user_id' => $user->id, 'email' => $user->email, 'password' => 'x']);
        }

        $client->postJson('/ajax/login', ['user_id' => $user->id, 'email' => $user->email, 'password' => 'x'])->assertTooManyRequests();
    }

    public function test_no_content_security_policy_is_sent_by_default(): void
    {
        $this->assertFalse($this->get('/login')->headers->has('Content-Security-Policy-Report-Only'));
    }

    public function test_report_only_mode_sends_a_policy_that_blocks_nothing(): void
    {
        config(['nina.security.csp' => 'report-only']);

        $this->assertStringContainsString("object-src 'none'", $this->get('/login')->headers->get('Content-Security-Policy-Report-Only'));
    }

    public function test_enforce_mode_sends_a_policy_that_blocks(): void
    {
        config(['nina.security.csp' => 'enforce']);

        $this->assertTrue($this->get('/login')->headers->has('Content-Security-Policy'));
    }

    public function test_a_page_script_carries_the_policy_nonce(): void
    {
        config(['nina.security.csp' => 'enforce']);

        $response = $this->withSession(['error' => 'A message'])->get('/login');
        preg_match("/'nonce-([^']+)'/", $response->headers->get('Content-Security-Policy'), $nonce);

        $this->assertStringContainsString('<script nonce="'.$nonce[1].'"', $response->getContent());
    }

    public function test_the_cookie_notice_script_carries_the_policy_nonce(): void
    {
        config(['nina.security.csp' => 'enforce']);

        $html = view('cookie-consent::index')->render();

        $this->assertStringContainsString('<script nonce=', $html);
    }

    public function test_sites_can_add_to_the_policy(): void
    {
        config(['nina.security.csp' => 'enforce', 'nina.security.csp-additions' => ['script-src' => ['https://cdn.example.com']]]);

        $this->assertStringContainsString('https://cdn.example.com', $this->get('/login')->headers->get('Content-Security-Policy'));
    }

    public function test_notices_cannot_break_out_of_their_script(): void
    {
        $html = $this->withSession(['error' => '`${alert(1)}</script><script>alert(2)//'])->get('/login')->getContent();

        $this->assertStringNotContainsString('</script><script>alert(2)', $html);
        $this->assertStringNotContainsString('Popup(`', $html);
    }

    public function test_query_logging_is_not_left_on(): void
    {
        $this->assertFalse(\Illuminate\Support\Facades\DB::logging());
    }
}
