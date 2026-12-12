<?php

namespace MrJohnMain\Nina\Tests\Feature;

use Illuminate\Testing\TestResponse;
use Laravel\Cashier\Cashier;
use MrJohnMain\Nina\Models\Category;
use MrJohnMain\Nina\Models\Help;
use MrJohnMain\Nina\Models\LogVisit;
use MrJohnMain\Nina\Models\Page;
use MrJohnMain\Nina\Models\Post;
use MrJohnMain\Nina\Models\User;
use MrJohnMain\Nina\Tests\FeatureTestCase;

/**
 * The admin area's Vue pages, by what they are given and what they send back.
 * How they look and behave is in tests/browser/panel.mjs.
 */
class AdminPanelTest extends FeatureTestCase
{
    private function as(int $level): User
    {
        $this->actingAs($user = $this->user(['level' => $level, 'name' => 'Person '.$level]));

        return $user;
    }

    private function writePost(array $attributes = []): Post
    {
        return Post::create($attributes + ['name' => 'A post', 'reference' => uniqid('post'), 'active' => true, 'published_at' => now()->subDay()]);
    }

    private function send(string $method, string $url, array $data = []): TestResponse
    {
        return $this->withHeaders(['X-Inertia' => 'true', 'X-Requested-With' => 'XMLHttpRequest', 'Accept' => 'text/html, application/xhtml+xml'])->json($method, $url, $data, ['Accept' => 'text/html, application/xhtml+xml']);
    }

    private function field(array $props, string $name): ?array
    {
        return collect($props['sections'])->flatMap(fn ($section) => $section['fields'])->first(fn ($field) => implode('.', $field['path']) === $name);
    }

    // Tables

    public function test_a_table_can_be_searched_filtered_and_sorted(): void
    {
        $this->as(2);
        $this->writePost(['name' => 'Wool']);
        $this->writePost(['name' => 'Wood', 'active' => false]);
        $this->writePost(['name' => 'Yarn']);

        $names = fn ($query) => collect($this->panel('/admin/post?'.$query)['records']['data'])->pluck('name')->all();

        $this->assertSame(['Wood', 'Wool'], $names('search=woo&sort=name&direction=asc'));
        $this->assertSame(['Wood'], $names('search=woo&filter=draft'));
        $this->assertSame(['Yarn', 'Wool', 'Wood'], $names('sort=name&direction=desc'));
    }

    public function test_a_table_ignores_columns_and_filters_that_it_does_not_have(): void
    {
        $this->as(2);
        $this->writePost();

        $this->get('/admin/post?sort=password&direction=sideways&filter=everything')->assertOk();
        $this->get('/admin/user?sort[]=name&search[]=a')->assertOk();
    }

    public function test_symbols_in_a_search_mean_themselves(): void
    {
        $this->as(2);
        $this->writePost(['name' => '100% wool']);
        $this->writePost(['name' => '100 hats']);

        $this->assertCount(1, $this->panel('/admin/post?search='.urlencode('100%'))['records']['data']);
    }

    public function test_an_author_can_only_change_their_own_posts(): void
    {
        $post = $this->writePost(['user_id' => $this->user()->id]);
        $this->as(1);

        $this->assertNull($this->panel('/admin/post')['records']['data'][0]['url']);
        $this->get("/admin/post/$post->id/edit")->assertForbidden();
        $this->send('PUT', "/admin/post/$post->id", ['name' => 'Mine', 'reference' => 'mine'])->assertForbidden();
        $this->send('DELETE', "/admin/post/$post->id")->assertForbidden();
    }

    // Forms

    public function test_a_post_is_created_from_what_its_form_sends(): void
    {
        $this->as(2);
        $category = Category::create(['name' => 'News', 'reference' => 'news', 'post' => true, 'active' => true]);

        $this->send('POST', '/admin/post', ['name' => 'New', 'reference' => 'new', 'content' => '<p>Hello</p>', 'published_at' => '2026-03-01', 'active' => true, 'registered' => false, 'category_id' => [$category->id], 'tag' => ['wool', 'hats']])
            ->assertRedirect('/admin/post/'.($post = Post::firstWhere('reference', 'new'))->id.'/edit')->assertSessionHas('message', 'Post created');

        $this->assertSame(['2026-03-01', ['News'], ['hats', 'wool']], [$post->published_at->toDateString(), $post->categories->pluck('name')->all(), $post->tags->pluck('name')->sort()->values()->all()]);
    }

    public function test_the_last_category_and_tag_can_be_removed(): void
    {
        $this->as(2);
        $category = Category::create(['name' => 'News', 'reference' => 'news', 'post' => true, 'active' => true]);
        $this->send('POST', '/admin/post', ['name' => 'New', 'reference' => 'new', 'category_id' => [$category->id], 'tag' => ['wool']]);
        $post = Post::firstWhere('reference', 'new');

        $this->send('PUT', "/admin/post/$post->id", ['name' => 'New', 'reference' => 'new', 'category_id' => [''], 'tag' => ['']])->assertRedirect();

        $this->assertSame([0, 0], [$post->categories()->count(), $post->tags()->count()]);
    }

    public function test_mistakes_go_back_to_the_form(): void
    {
        $this->as(2);

        $this->send('POST', '/admin/post', ['name' => ''])->assertRedirect()->assertSessionHasErrors(['name', 'reference']);
    }

    public function test_other_scripts_still_get_json(): void
    {
        $this->as(2);

        $this->postJson('/admin/post', ['name' => 'New', 'reference' => 'new'])->assertOk()->assertJson(['success' => true, 'message' => 'Post created']);
    }

    public function test_each_part_of_a_page_depends_on_its_template(): void
    {
        $this->as(2);

        $props = $this->panel('/admin/page/create');

        $this->assertArrayNotHasKey('when', $this->field($props, 'content'));
        $this->assertSame(['three', 'four'], $this->field($props, 'content_3')['when']['in']);
    }

    public function test_the_addresses_content_used_to_be_edited_at_lead_to_the_form(): void
    {
        $this->as(2);
        $post = $this->writePost();

        $this->get('/admin/post/full')->assertRedirect('/admin/post/create');
        $this->get("/admin/post/full/$post->id")->assertRedirect("/admin/post/$post->id/edit");
    }

    public function test_nobody_is_offered_a_level_above_their_own(): void
    {
        $this->as(2);

        $this->assertSame(['Standard', 'Author', 'Admin'], array_column($this->field($this->panel('/admin/user/create'), 'level')['options'], 'label'));
    }

    public function test_someone_above_an_admin_cannot_be_changed_or_deleted(): void
    {
        $above = $this->user(['level' => 4]);
        $this->as(2);

        $this->get("/admin/user/$above->id/edit")->assertForbidden();
        $this->send('PUT', "/admin/user/$above->id", ['id' => $above->id, 'name' => 'Changed', 'email' => $above->email])->assertForbidden();
        $this->send('DELETE', "/admin/user/$above->id")->assertForbidden();
    }

    public function test_an_address_form_without_delivery_leaves_a_delivery_address_alone(): void
    {
        $user = $this->user();
        $user->addresses()->create(['delivery' => true, 'line_1' => '1 High Street']);
        $this->as(2);

        $this->send('PUT', "/admin/user/$user->id", ['id' => $user->id, 'name' => $user->name, 'email' => $user->email, 'line_1' => ['billing' => '2 Low Street']])->assertRedirect();

        $this->assertSame(['1 High Street', '2 Low Street'], $user->addresses()->orderBy('line_1')->pluck('line_1')->all());
    }

    // The dashboard

    /** A widget's data, by itself on the dashboard */
    private function shown(string $key, string $range = '30-days')
    {
        $this->put('/admin/dashboard', ['widgets' => [['key' => $key, 'width' => 'half']]])->assertSessionHasNoErrors();

        return $this->panel('/admin?range='.$range)['widgets'][0]['data'];
    }

    private function library(): array
    {
        return array_column($this->panel('/admin')['library'], 'key');
    }

    private function chosen(): array
    {
        return array_column($this->panel('/admin')['widgets'], 'width', 'key');
    }

    private function visitor(string $visitor, array $attributes = []): LogVisit
    {
        return tap(LogVisit::create($attributes + ['visitor' => $visitor, 'ip' => '192.0.2.1', 'path' => '/about', 'entry' => true, 'source' => 'direct']), fn ($visit) => isset($attributes['created_at']) ? $visit->forceFill(['created_at' => $attributes['created_at']])->save() : null);
    }

    public function test_every_widget_works_with_and_without_anything_to_show(): void
    {
        config(['nina.plans' => ['free' => ['name' => 'Free'], 'pro' => ['name' => 'Pro', 'price' => 6]]]);
        $user = $this->as(4);
        $library = $this->library();
        $this->put('/admin/dashboard', ['widgets' => array_map(fn ($key) => ['key' => $key, 'width' => 'half'], $library)])->assertSessionHasNoErrors();

        foreach (['nothing', 'something'] as $having) {
            foreach ($this->panel('/admin')['widgets'] as $widget) {
                $this->assertNotNull($widget['data'], $widget['key'].' with '.$having);
            }

            $this->visitor('a', ['referrer' => 'example.com', 'referrer_url' => 'https://example.com/a', 'search_term' => 'wool', 'campaign' => 'winter', 'device' => 'Phone', 'browser' => 'Safari', 'platform' => 'iOS', 'source' => 'search']);
            $this->visitor('a', ['found' => false, 'user_id' => $user->id]);
            $this->writePost()->logs()->create(['ip' => '192.0.2.1']);
            \MrJohnMain\Nina\Models\LogAccess::logSuccess($user, 'login');
            \MrJohnMain\Nina\Models\LogAccess::logFailure('someone@example.invalid', 'login', 'Bad password');
        }

        $this->assertCount(count($library), $this->chosen());
    }

    public function test_someones_choice_is_kept_and_is_only_theirs(): void
    {
        $this->as(2);
        $start = $this->chosen();
        $this->put('/admin/dashboard', ['widgets' => [['key' => 'pages', 'width' => 'full'], ['key' => 'visitors', 'width' => 'quarter']]])->assertRedirect();
        $this->assertSame(['pages' => 'full', 'visitors' => 'quarter'], $this->chosen());

        $this->as(3);
        $this->assertSame($start, $this->chosen());
    }

    public function test_a_choice_can_be_undone_or_be_nothing(): void
    {
        $this->as(2);
        $start = $this->chosen();

        $this->put('/admin/dashboard', ['widgets' => []])->assertSessionHasNoErrors();
        $this->assertSame([], $this->chosen());

        $this->delete('/admin/dashboard')->assertRedirect();
        $this->assertSame($start, $this->chosen());
    }

    public function test_only_widgets_someone_may_have_can_be_chosen(): void
    {
        $this->as(1);

        foreach ([['key' => 'sales', 'width' => 'half'], ['key' => 'recent-visits', 'width' => 'half'], ['key' => 'nonsense', 'width' => 'half'], ['key' => 'attention', 'width' => 'enormous']] as $widget) {
            $this->putJson('/admin/dashboard', ['widgets' => [$widget]])->assertUnprocessable();
        }
    }

    public function test_a_widget_whose_component_is_turned_off_goes(): void
    {
        $this->as(2);
        $this->put('/admin/dashboard', ['widgets' => [['key' => 'subscribers', 'width' => 'half'], ['key' => 'users', 'width' => 'half']]]);

        config(['nina.components.billing' => false]);

        $this->assertSame(['users' => 'half'], $this->chosen());
        $this->assertSame([], array_values(array_filter($this->library(), fn ($key) => preg_match('/subscri|plans/', $key))));
    }

    public function test_a_site_without_anything_to_sell_starts_with_its_visitors(): void
    {
        config(['nina.components.commerce' => false, 'nina.components.billing' => false]);
        $this->as(2);

        $this->assertSame([
            'attention' => 'full',
            'visitors' => 'quarter', 'page-views' => 'quarter', 'pages-each' => 'quarter', 'users' => 'quarter',
            'visitors-trend' => 'half', 'users-trend' => 'half',
            'pages' => 'third', 'referrers' => 'third', 'sources' => 'third',
        ], $this->chosen());
    }

    public function test_what_is_waiting_is_listed_and_nothing_else_is(): void
    {
        $user = $this->as(2);
        Help::withoutEvents(fn () => Help::create(['user_id' => $user->id, 'name' => 'Help', 'content' => 'Please']));
        $this->writePost(['active' => false]);

        $this->assertSame(['open help ticket', 'draft post'], array_column($this->shown('attention'), 'label'));
    }

    public function test_people_are_counted_once_and_compared_with_the_period_before(): void
    {
        $this->as(2);
        $this->visitor('a');
        $this->visitor('a', ['created_at' => now()->subDays(5)]);
        $this->visitor('b', ['created_at' => now()->subDays(5)]);
        $this->visitor('a', ['created_at' => now()->subDays(40)]);

        $this->assertSame(['shown' => '2', 'change' => ['up', 'Up 100%']], $this->shown('visitors'));
        $this->assertSame(['shown' => '3', 'change' => ['up', 'Up 200%']], $this->shown('page-views'));
        $this->assertSame('1.5', $this->shown('pages-each')['shown']);

        $points = collect($this->shown('visitors-trend')['points']);
        $this->assertEquals([30, 3, 1], [$points->count(), $points->sum('now'), $points->sum('before')]);
    }

    public function test_pages_have_unique_visitors_and_total_views(): void
    {
        $this->as(2);
        $this->visitor('a');
        $this->visitor('a', ['entry' => false]);
        $this->visitor('b', ['path' => '/']);
        $this->visitor('c', ['path' => '/gone', 'found' => false]);

        $this->assertSame([['/', '1', '1'], ['/about', '1', '2']], collect($this->shown('pages')['rows'])->map(fn ($row) => [$row['label'], ...$row['cells']])->sort()->values()->all());
        $this->assertSame([['/gone', 'This site', '1']], array_map(fn ($row) => [$row['label'], ...$row['cells']], $this->shown('broken-links')['rows']));
    }

    public function test_where_people_come_from_only_counts_arrivals(): void
    {
        $this->as(2);
        $this->visitor('a', ['source' => 'search', 'referrer' => 'google.com', 'search_term' => 'wool']);
        $this->visitor('a', ['source' => null, 'entry' => false]);

        $this->assertSame([['Search engines', 1]], array_map(fn ($row) => [$row['label'], $row['value']], $this->shown('sources')['rows']));
        $this->assertSame([['google.com', ['1', '1']]], array_map(fn ($row) => [$row['label'], $row['cells']], $this->shown('referrers')['rows']));
        $this->assertSame(['wool'], array_column($this->shown('search-terms')['rows'], 'label'));
    }

    public function test_every_period_can_be_shown(): void
    {
        $this->as(2);

        foreach (['7-days' => 7, '30-days' => 30, '13-weeks' => 13, '12-months' => 12, 'nonsense' => 30] as $range => $columns) {
            $this->assertCount($columns, $this->shown('users-trend', $range)['points'], $range);
        }
    }

    public function test_subscriptions_are_counted_while_they_are_paid_for(): void
    {
        config(['nina.plans' => ['free' => ['name' => 'Free'], 'pro' => ['name' => 'Pro', 'price' => 6]]]);
        $this->as(2);

        foreach ([['active', null], ['active', now()->addWeek()], ['past_due', null], ['canceled', now()->subDay()], ['incomplete_expired', null]] as $index => [$status, $ends]) {
            Cashier::$subscriptionModel::create(['user_id' => $this->user()->id, 'type' => 'default', 'stripe_id' => 'sub_'.$index, 'stripe_status' => $status, 'ends_at' => $ends]);
        }

        $this->assertSame(['shown' => '3', 'note' => '4 joined, 1 left'], $this->shown('subscribers'));
        $this->assertSame('£18.00', $this->shown('subscription-income')['shown']);
        $this->assertContains('subscription with a failed payment', array_column($this->shown('attention'), 'label'));
    }

    public function test_an_author_sees_content_but_not_money_or_people(): void
    {
        $this->as(1);

        $this->assertSame(['attention', 'content-views', 'content-views-trend', 'most-viewed'], $this->library());
    }

    public function test_one_mistake_leaves_the_rest_of_the_dashboard_alone(): void
    {
        \Illuminate\Support\Facades\Exceptions::fake();
        $this->as(2);
        \Illuminate\Support\Facades\Schema::rename('log_views', 'log_views_gone');

        try {
            $this->assertNull($this->shown('content-views'));
        } finally {
            \Illuminate\Support\Facades\Schema::rename('log_views_gone', 'log_views');
        }
    }

    // Finding things

    public function test_the_search_finds_what_someone_can_open(): void
    {
        $this->user(['name' => 'Woolly Person']);
        $this->writePost(['name' => 'Wool']);
        Page::create(['name' => 'Wool shops', 'reference' => 'shops']);
        $find = fn () => collect($this->getJson('/admin/search?search_term=wool')->assertOk()->json('data'))->pluck('name')->all();

        $this->as(2);
        $this->assertSame(['Woolly Person', 'Wool shops', 'Wool'], $find());

        $this->as(1);
        $this->assertSame([], $find());
    }

    public function test_the_search_has_room_for_what_is_someones_own(): void
    {
        foreach (range(1, 8) as $other) {
            $this->writePost(['name' => "A wool post $other", 'user_id' => $this->user()->id]);
        }

        $author = $this->as(1);
        $this->writePost(['name' => 'Z wool post', 'user_id' => $author->id]);

        $this->assertSame(['Z wool post'], array_column($this->getJson('/admin/search?search_term=wool')->json('data'), 'name'));
    }

    public function test_a_message_is_not_given_again_to_a_page_that_asks_for_part_of_itself(): void
    {
        $this->as(2);

        $this->withSession(['_flash' => ['new' => [], 'old' => ['message']], 'message' => 'Saved']);
        $this->assertSame('Saved', $this->panel('/admin/post')['notice']['text']);
        $again = $this->get('/admin/post', ['X-Inertia' => 'true', 'X-Inertia-Partial-Component' => 'RecordIndex', 'X-Inertia-Partial-Data' => 'records'])->json('props');

        $this->assertSame([true, null], [array_key_exists('notice', $again), $again['notice']]);
    }

    public function test_the_panel_is_only_for_staff(): void
    {
        $this->get('/admin')->assertRedirect('/login');
        $this->as(0);
        $this->get('/admin')->assertRedirect('/');
        $this->get('/admin/search?search_term=a')->assertRedirect('/');
        $this->as(1);
        $this->get('/admin/user')->assertRedirect('/');
    }
}
