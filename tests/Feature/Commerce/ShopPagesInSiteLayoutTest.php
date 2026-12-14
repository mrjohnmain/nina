<?php

namespace MrJohnMain\Nina\Tests\Feature\Commerce;

use Illuminate\Support\Facades\File;
use MrJohnMain\Nina\Models\Text;
use MrJohnMain\Nina\Tests\CommerceTestCase;

/**
 * NINA's shop pages inside a site's own layout, which puts its fonts in the head section as the docs say
 */
class ShopPagesInSiteLayoutTest extends CommerceTestCase
{
    private string $views;

    protected function setUp(): void
    {
        parent::setUp();

        $this->views = sys_get_temp_dir().'/nina-site-views-'.uniqid();
        File::ensureDirectoryExists($this->views.'/layouts');
        File::put($this->views.'/layouts/app.blade.php', "@extends('nina::layouts.app')\n@section('head')<meta name=\"site-fonts\">@endsection");
        app('view')->getFinder()->prependLocation($this->views);
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->views);

        parent::tearDown();
    }

    public function test_an_order_keeps_the_sites_head_as_well_as_its_own(): void
    {
        $this->get($this->paidOrder()->url)->assertOk()->assertSee('<meta name="site-fonts">', false)->assertSee('<meta name="robots" content="noindex">', false);
    }

    public function test_a_basket_without_its_text_has_no_empty_panel_beside_it(): void
    {
        $this->addToBasket($this->product());

        $this->get('/basket')->assertOk()->assertDontSee('Information / Actions');
    }

    public function test_a_basket_shows_its_text_beside_it(): void
    {
        Text::create(['name' => 'Basket Listing', 'reference' => 'basket-index', 'content' => '<p>Bikes are collected from the workshop.</p>', 'active' => true]);
        $this->addToBasket($this->product());

        $this->get('/basket')->assertOk()->assertSee('Bikes are collected from the workshop.')->assertDontSee('<p><p>', false);
    }
}
