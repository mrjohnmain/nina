<?php

namespace MrJohnMain\Nina\Tests\Feature;

use MrJohnMain\Nina\Tests\FeatureTestCase;

/**
 * The login and password pages sit within the page's width, like every other page
 */
class AuthPagesTest extends FeatureTestCase
{
    public function test_the_login_page_is_in_a_container(): void
    {
        $this->get('/login')->assertOk()->assertSee('class="container auth-page login-page"', false);
    }

    public function test_forgetting_a_password_is_a_link_rather_than_a_second_button(): void
    {
        $this->get('/login')->assertSee('<p class="auth-switch"><a href="'.route('password.request').'">', false)->assertDontSee('btn btn-primary" href="'.route('password.request'), false);
    }

    public function test_the_login_page_explains_itself_without_a_side_panel(): void
    {
        $this->get('/login')->assertSee('auth-intro', false)->assertDontSee('Information</div>', false);
    }

    public function test_the_login_page_offers_an_account_only_when_anyone_can_register(): void
    {
        config(['nina.registration.mode' => 'invite']);
        $this->get('/login')->assertDontSee('Create an account');

        config(['nina.registration.mode' => 'open']);
        $this->get('/login')->assertSee('Create an account');
    }

    public function test_a_registration_code_has_a_label_of_its_own(): void
    {
        config(['nina.registration.mode' => 'invite']);

        $this->get('/register')->assertSeeInOrder(['<label for="reference" class="form-label">Registration code</label>', '<label for="email" class="form-label">Email address</label>', 'id="email"'], false);
    }

    public function test_asking_for_a_new_password_is_in_a_container(): void
    {
        $this->get('/password/reset')->assertOk()->assertSee('class="container auth-page password-email-page"', false);
    }

    public function test_resetting_a_password_is_in_a_container(): void
    {
        $this->get('/password/reset/token?email=someone@example.invalid')->assertOk()->assertSee('class="container auth-page password-reset-page"', false);
    }

    public function test_confirming_a_password_is_in_a_container(): void
    {
        $this->actingAs($this->user());

        $this->get('/password/confirm')->assertOk()->assertSee('class="container auth-page password-confirm-page"', false);
    }
}
