<?php

namespace MrJohnMain\Nina\Tests\Feature;

use Illuminate\Support\Facades\Schema;
use MrJohnMain\Nina\Library\Url;
use MrJohnMain\Nina\Models\LogUrl;
use MrJohnMain\Nina\Models\Post;
use MrJohnMain\Nina\Models\Url as UrlModel;
use MrJohnMain\Nina\Tests\FeatureTestCase;

class ShortUrlTest extends FeatureTestCase
{
    private const TARGET = 'https://example.com/a/long/address';

    private const ADMIN_LEVEL = 2;

    private const AUTHOR_LEVEL = 1;

    private const AJAX = ['X-Requested-With' => 'XMLHttpRequest'];

    private function admin()
    {
        return $this->actingAs($this->user(['level' => self::ADMIN_LEVEL]));
    }

    public function test_a_short_url_needs_no_parent(): void
    {
        $this->assertTrue(Schema::hasColumn('urls', 'parent_id') && UrlModel::create(['url' => self::TARGET])->exists);
    }

    public function test_a_code_is_made_if_none_is_given(): void
    {
        $this->assertMatchesRegularExpression('/^[A-Z0-9]{6}$/', Url::generate(self::TARGET, null)->code);
    }

    public function test_a_code_can_be_chosen(): void
    {
        $this->assertSame('SUMMER', Url::generate(self::TARGET, 'summer')->code);
    }

    public function test_a_taken_code_is_refused(): void
    {
        Url::generate(self::TARGET, 'SUMMER');

        $this->assertFalse(Url::generate(self::TARGET, 'summer'));
    }

    public function test_it_gives_its_full_address(): void
    {
        $this->assertSame(url('/url/SUMMER'), Url::generate(self::TARGET, 'summer')->full_url);
    }

    public function test_visiting_it_redirects(): void
    {
        Url::generate(self::TARGET, 'SUMMER');

        $this->get('/url/SUMMER')->assertRedirect(self::TARGET);
    }

    public function test_a_code_works_in_any_case(): void
    {
        Url::generate(self::TARGET, 'SUMMER');

        $this->get('/url/summer')->assertRedirect(self::TARGET);
    }

    public function test_an_unknown_code_is_not_found(): void
    {
        $this->get('/url/NOPE')->assertNotFound();
    }

    public function test_it_can_belong_to_a_record(): void
    {
        $post = Post::withoutEvents(fn () => Post::create(['name' => 'A post', 'reference' => 'a-post', 'active' => true, 'user_id' => $this->user()->id]));

        $url = Url::generateFromModel($post);

        $this->assertTrue($url->parent->is($post));
    }

    public function test_a_records_short_url_goes_to_the_record(): void
    {
        $post = Post::withoutEvents(fn () => Post::create(['name' => 'A post', 'reference' => 'a-post', 'active' => true, 'user_id' => $this->user()->id]));

        $this->assertSame(route('post.show', $post->id), Url::generateFromModel($post)->url);
    }

    public function test_a_visit_is_logged_with_the_log_component_on(): void
    {
        config(['nina.components.log' => true]);
        Url::generate(self::TARGET, 'SUMMER');

        $this->get('/url/SUMMER');

        $this->assertSame(1, LogUrl::count());
    }

    public function test_a_visit_is_not_logged_with_the_log_component_off(): void
    {
        config(['nina.components.log' => false]);
        Url::generate(self::TARGET, 'SUMMER');

        $this->get('/url/SUMMER');

        $this->assertSame(0, LogUrl::count());
    }

    public function test_the_admin_page_opens(): void
    {
        $this->admin()->get(route('admin.url.index'))->assertOk();
    }

    public function test_the_admin_form_opens(): void
    {
        $this->admin()->get(route('admin.url.create'), self::AJAX)->assertOk();
    }

    public function test_the_admin_table_has_the_full_address(): void
    {
        Url::generate(self::TARGET, 'SUMMER');

        $this->admin()->get(route('admin.url.data'))->assertOk()->assertJsonPath('data.0.full_url', url('/url/SUMMER'));
    }

    public function test_an_admin_can_create_one_with_a_generated_code(): void
    {
        $this->admin()->post(route('admin.url.store'), ['url' => self::TARGET], self::AJAX)->assertOk();

        $this->assertMatchesRegularExpression('/^[A-Z0-9]{6}$/', UrlModel::first()->code);
    }

    public function test_an_admin_can_choose_a_code(): void
    {
        $this->admin()->post(route('admin.url.store'), ['url' => self::TARGET, 'code' => 'summer'], self::AJAX)->assertOk();

        $this->assertSame('SUMMER', UrlModel::first()->code);
    }

    public function test_an_admin_cannot_reuse_a_code(): void
    {
        Url::generate(self::TARGET, 'SUMMER');

        $this->admin()->postJson(route('admin.url.store'), ['url' => self::TARGET, 'code' => 'summer'])->assertStatus(422);
    }

    public function test_a_code_cannot_hold_a_slash(): void
    {
        $this->admin()->postJson(route('admin.url.store'), ['url' => self::TARGET, 'code' => 'a/b'])->assertStatus(422);
    }

    public function test_it_only_goes_to_web_addresses(): void
    {
        $this->admin()->postJson(route('admin.url.store'), ['url' => 'javascript:alert(1)'])->assertStatus(422);
    }

    public function test_an_address_must_fit_its_column(): void
    {
        $this->admin()->postJson(route('admin.url.store'), ['url' => 'https://example.com/'.str_repeat('a', 300)])->assertStatus(422);
    }

    public function test_an_admin_can_change_one_and_keep_its_code(): void
    {
        $url = Url::generate(self::TARGET, 'SUMMER');

        $this->admin()->put(route('admin.url.update', $url->id), ['url' => 'https://example.com/new', 'code' => 'SUMMER'], self::AJAX)->assertOk();

        $this->assertSame('https://example.com/new', $url->fresh()->url);
    }

    public function test_an_admin_can_delete_one(): void
    {
        $url = Url::generate(self::TARGET, 'SUMMER');

        $this->admin()->deleteJson(route('admin.url.destroy', $url->id))->assertOk();

        $this->assertNull($url->fresh());
    }

    public function test_an_author_cannot_manage_them(): void
    {
        $this->actingAs($this->user(['level' => self::AUTHOR_LEVEL]))->get(route('admin.url.index'))->assertRedirect(route('home'));
    }
}
