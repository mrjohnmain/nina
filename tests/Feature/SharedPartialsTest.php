<?php

namespace MrJohnMain\Nina\Tests\Feature;

use MrJohnMain\Nina\Tests\FeatureTestCase;

class SharedPartialsTest extends FeatureTestCase
{
    public function test_guests_can_find_the_login_page(): void
    {
        $this->get('/')->assertSee(route('login'), false);
    }

    public function test_an_invite_only_site_does_not_offer_registration(): void
    {
        config(['nina.registration.mode' => 'invite']);

        $this->get('/')->assertDontSee(route('register'), false);
    }

    public function test_an_open_site_offers_registration(): void
    {
        config(['nina.registration.mode' => 'open']);

        $this->get('/')->assertSee(route('register'), false);
    }

    public function test_someone_logged_in_can_log_out(): void
    {
        $this->actingAs($this->user())->get('/')->assertSee(route('logout'), false);
    }

    public function test_someone_logged_in_is_not_offered_the_login_page(): void
    {
        $this->actingAs($this->user())->get('/')->assertDontSee('href="'.route('login').'"', false);
    }

    public function test_a_page_has_each_modal_once(): void
    {
        $this->assertSame(1, substr_count($this->get('/')->getContent(), 'id="remote-modal-1"'));
    }

    public function test_a_page_has_the_login_modal_once(): void
    {
        $this->assertSame(1, substr_count($this->actingAs($this->user())->get('/')->getContent(), 'id="ajax-login"'));
    }

    public function test_a_layout_including_the_partials_itself_still_gets_them_once(): void
    {
        $html = \Illuminate\Support\Facades\Blade::render("@include('nina::common.modal')@include('nina::common.modal')");

        $this->assertSame(1, substr_count($html, 'id="remote-modal-1"'));
    }

    public function test_the_link_list_closes_its_own_tags(): void
    {
        $html = view('nina::common.embed.link')->render();

        $this->assertSame([1, 1, 1, 1, 0], [substr_count($html, '<div'), substr_count($html, '</div>'), substr_count($html, '<nav'), substr_count($html, '</nav>'), substr_count($html, '</li>')]);
    }
}
