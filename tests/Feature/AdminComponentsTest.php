<?php

namespace MrJohnMain\Nina\Tests\Feature;

use Illuminate\Support\Facades\DB;
use MrJohnMain\Nina\Models\Post;
use MrJohnMain\Nina\Tests\FeatureTestCase;

/**
 * The admin area of a site that only has posts. Other components' tables do not exist, so
 * anything that looks for them fails.
 */
class AdminComponentsTest extends FeatureTestCase
{
    /** This site has fewer tables than the rest, so it cannot share their database. */
    protected function setUp(): void
    {
        \Illuminate\Foundation\Testing\RefreshDatabaseState::$migrated = false;

        parent::setUp();

        $this->actingAs($this->user(['level' => 4]));
    }

    protected function tearDown(): void
    {
        \Illuminate\Foundation\Testing\RefreshDatabaseState::$migrated = false;

        parent::tearDown();
    }

    protected function connectionsToTransact(): array
    {
        return [];
    }

    protected function getEnvironmentSetUp($app): void
    {
        parent::getEnvironmentSetUp($app);

        foreach (array_keys($app['config']->get('nina.components')) as $component) {
            $app['config']->set('nina.components.'.$component, $component === 'post');
        }
    }

    public function test_the_menu_only_has_what_is_on(): void
    {
        $this->assertSame([
            'Home' => ['Dashboard'],
            'Content' => ['Posts', 'Categories'],
            'People' => ['Users'],
            'Site' => ['Short Links', 'Image Modifier', 'Information', 'Settings', 'Widget Usage', 'Updates'],
        ], array_map('array_keys', $this->menu('/admin')));
    }

    public function test_the_dashboard_only_has_what_is_on(): void
    {
        $props = $this->panel('/admin');

        $this->assertSame(['attention', 'users', 'users-trend', 'newest-users', 'content-views', 'content-views-trend', 'most-viewed'], array_column($props['library'], 'key'));
        $this->assertSame(['attention', 'users', 'content-views', 'users-trend', 'content-views-trend', 'most-viewed'], array_column($props['widgets'], 'key'));
        $this->assertSame(['New post'], array_column($props['shortcuts'], 'name'));
    }

    public function test_the_dashboard_does_not_look_for_what_is_off(): void
    {
        DB::enableQueryLog();
        $this->panel('/admin');

        $this->assertDoesNotMatchRegularExpression('/\b(orders|subscriptions|help|form_responses|pages|articles|products|log_access|log_visits)\b/', implode("\n", array_column(DB::getQueryLog(), 'query')));
    }

    public function test_the_search_only_looks_through_what_is_on(): void
    {
        Post::create(['name' => 'Wool', 'reference' => 'wool']);

        $this->getJson('/admin/search?search_term=wool')->assertOk()->assertJsonCount(1, 'data');
    }

    public function test_a_post_can_be_saved_without_the_rest(): void
    {
        $this->post('/admin/post', ['name' => 'Wool', 'reference' => 'wool', 'published_at' => '2026-03-01', 'active' => 1, 'tag' => ['knitting']])->assertSessionHasNoErrors()->assertRedirect();

        $this->assertSame(1, Post::first()->tags()->count());
    }

    public function test_a_user_has_nowhere_to_deliver_to(): void
    {
        $titles = array_column($this->panel('/admin/user/create')['sections'], 'title');

        $this->assertSame([true, false], [in_array('Address', $titles), in_array('Delivery address', $titles)]);
    }

    public function test_media_is_not_offered_when_it_is_off(): void
    {
        config(['nina.media-for-images' => true]);

        $this->assertNotContains('Media', array_column($this->panel('/admin/post/create')['sections'], 'title'));
    }

    public function test_what_is_off_cannot_be_reached(): void
    {
        foreach (['page', 'article', 'faq', 'gallery', 'media', 'link', 'text', 'calendar', 'form', 'response', 'help', 'registration-token', 'product', 'commerce', 'order', 'payment', 'voucher', 'shop', 'currency', 'vat-rate', 'log/access'] as $path) {
            $this->get('/admin/'.$path)->assertRedirect('/');
        }
    }
}
