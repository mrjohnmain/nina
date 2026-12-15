<?php

namespace MrJohnMain\Nina\Tests\Feature;

use Illuminate\Support\Facades\Schema;
use MrJohnMain\Nina\Library\Widget;
use MrJohnMain\Nina\Library\WidgetUsage;
use MrJohnMain\Nina\Models\LogWidget as Usage;
use MrJohnMain\Nina\Tests\FeatureTestCase;

/**
 * Counting how often widgets are shown and used
 */
class WidgetUsageTest extends FeatureTestCase
{
    private const INERTIA = ['X-Inertia' => 'true', 'X-Requested-With' => 'XMLHttpRequest', 'Accept' => 'text/html, application/xhtml+xml'];

    /** How many times each widget, action and reference was logged */
    private function counts(): array
    {
        return Usage::selectRaw('widget, action, reference, count(*) as uses')->groupBy('widget', 'action', 'reference')->orderBy('widget')->orderBy('action')->get()
            ->map(fn ($usage) => [$usage->widget, $usage->action, $usage->reference, (int) $usage->uses])->all();
    }

    public function test_showing_a_widget_counts_a_view(): void
    {
        Widget::dice('2d6');

        $this->assertSame([['dice', 'view', '2d6', 1]], $this->counts());
    }

    public function test_each_view_is_logged(): void
    {
        Widget::timer('a');
        Widget::timer('a');

        $this->assertSame([['timer', 'view', 'a', 2]], $this->counts());
    }

    public function test_each_use_is_logged_with_when_it_happened(): void
    {
        $this->travelTo('2030-01-02 10:15:00');

        Widget::timer();

        $this->assertSame('2030-01-02 10:15:00', Usage::sole()->created_at->toDateTimeString());
    }

    public function test_a_widget_that_draws_nothing_is_not_counted(): void
    {
        Widget::feed('nothing');

        $this->assertSame(0, Usage::count());
    }

    public function test_the_page_is_counted(): void
    {
        $this->get('/form/nothing');
        WidgetUsage::record('dice', 'view', null, '/games');

        $this->assertSame('/games', Usage::sole()->path);
    }

    public function test_a_submission_is_counted(): void
    {
        \Illuminate\Support\Facades\Notification::fake();

        $this->postJson('/widget/newsletter', ['email' => 'ada@example.com'])->assertOk();

        $this->assertSame([['newsletter', 'submit', null, 1]], $this->counts());
    }

    public function test_a_refused_submission_is_not_counted(): void
    {
        $this->postJson('/widget/qr', ['url' => 'https://example.com'])->assertUnprocessable();

        $this->assertSame(0, Usage::count());
    }

    public function test_a_script_can_report_a_use(): void
    {
        $this->postJson('/widget-usage/dice', ['action' => 'roll', 'reference' => '2d6', 'path' => '/dice'])->assertNoContent();

        $this->assertSame([['dice', 'roll', '2d6', 1]], $this->counts());
    }

    public function test_only_widgets_that_exist_can_be_reported(): void
    {
        $this->postJson('/widget-usage/nothing', ['action' => 'roll'])->assertNotFound();
    }

    public function test_an_action_must_be_a_plain_word(): void
    {
        $this->postJson('/widget-usage/dice', ['action' => 'Roll <b>'])->assertUnprocessable()->assertJsonValidationErrors('action');
    }

    public function test_nothing_about_who_is_kept(): void
    {
        $this->actingAs($this->user())->postJson('/widget-usage/dice', ['action' => 'roll']);

        $this->assertSame(['id', 'widget', 'action', 'reference', 'path', 'created_at', 'updated_at'], Schema::getColumnListing('log_widgets'));
    }

    public function test_counting_can_be_turned_off(): void
    {
        config(['nina.widgets.log-usage' => false]);

        Widget::dice();

        $this->assertSame(0, Usage::count());
    }

    public function test_a_widget_still_works_where_counting_fails(): void
    {
        Schema::drop('log_widgets');

        $this->assertStringContainsString('data-nina-dice', Widget::dice());
    }

    public function test_the_admin_area_lists_the_counts(): void
    {
        WidgetUsage::record('dice', 'roll', '2d6', '/dice');

        $this->actingAs($this->user(['level' => 4]))->assertPanelSees('/admin/widget-usage', ['dice', 'Roll', '/dice']);
    }

    public function test_the_admin_area_can_leave_out_views(): void
    {
        WidgetUsage::record('dice', 'view', null, '/dice');
        WidgetUsage::record('timer', 'add', null, '/timers');

        $this->actingAs($this->user(['level' => 4]))->assertPanelSees('/admin/widget-usage?filter=used', ['timer'], ['/dice']);
    }

    public function test_the_admin_area_is_not_for_authors(): void
    {
        $this->actingAs($this->user(['level' => 1]))->get('/admin/widget-usage')->assertRedirect();
    }

    // Found in the second review

    public function test_counting_works_where_tables_have_a_prefix(): void
    {
        config(['database.connections.prefixed' => ['prefix' => 'site_'] + config('database.connections.'.config('database.default'))]);
        \Illuminate\Support\Facades\DB::setDefaultConnection('prefixed');
        (require __DIR__.'/../../database/migrations/updates/2026_12_14_130000_log_widgets.php')->up();

        WidgetUsage::record('dice', 'roll', null, '/dice');
        WidgetUsage::record('dice', 'roll', null, '/dice');

        $this->assertSame(2, \Illuminate\Support\Facades\DB::table('log_widgets')->count());
    }

    public function test_a_widget_is_counted_by_one_name_however_it_is_written(): void
    {
        $this->postJson('/widget-usage/DICE', ['action' => 'roll'])->assertNoContent();
        $this->postJson('/widget-usage/Dice_', ['action' => 'roll'])->assertNoContent();

        $this->assertSame([['dice', 'roll', null, 2]], $this->counts());
    }

    public function test_a_script_can_only_report_what_its_widget_does(): void
    {
        $this->postJson('/widget-usage/dice', ['action' => 'explode'])->assertUnprocessable()->assertJsonValidationErrors('action');
    }

    public function test_the_page_comes_from_the_request_not_the_script(): void
    {
        $this->postJson('/widget-usage/dice', ['action' => 'roll', 'path' => '/made-up'], ['Referer' => url('/games?round=2')]);

        $this->assertSame('/games', Usage::sole()->path);
    }

    public function test_a_page_on_another_site_is_not_kept(): void
    {
        $this->postJson('/widget-usage/dice', ['action' => 'roll'], ['Referer' => 'https://elsewhere.example/page']);

        $this->assertNull(Usage::sole()->path);
    }

    public function test_a_reference_must_be_plain(): void
    {
        $this->postJson('/widget-usage/dice', ['action' => 'roll', 'reference' => '<script>'])->assertUnprocessable()->assertJsonValidationErrors('reference');
    }

    public function test_widgets_shown_in_the_admin_area_are_not_counted(): void
    {
        $this->get('/admin');
        $this->app['request'] = \Illuminate\Http\Request::create('/admin/page/1/edit');

        Widget::dice();

        $this->assertSame(0, Usage::count());
    }

    public function test_a_page_fetched_ahead_of_time_is_not_counted(): void
    {
        $this->app['request'] = \Illuminate\Http\Request::create('/dice', 'GET', [], [], [], ['HTTP_SEC_PURPOSE' => 'prefetch']);

        Widget::dice();

        $this->assertSame(0, Usage::count());
    }

    public function test_a_widget_drawn_into_a_page_by_a_script_counts_that_page(): void
    {
        $this->app['request'] = \Illuminate\Http\Request::create('/form/contact', 'GET', [], [], [], ['HTTP_X_REQUESTED_WITH' => 'XMLHttpRequest', 'HTTP_REFERER' => url('/contact-us')]);

        Widget::dice();

        $this->assertSame('/contact-us', Usage::sole()->path);
    }

    public function test_the_honeypot_is_not_counted_as_a_submission(): void
    {
        $this->postJson('/widget/newsletter', ['email' => 'ada@example.com', 'hny' => 'spam'])->assertOk();

        $this->assertSame(0, Usage::where('action', 'submit')->count());
    }

    public function test_a_missing_table_is_only_mentioned_once_a_request(): void
    {
        Schema::drop('log_widgets');
        \Illuminate\Support\Facades\Log::spy();

        Widget::dice();
        Widget::timer();

        \Illuminate\Support\Facades\Log::shouldHaveReceived('warning')->once();
    }

    public function test_old_uses_are_pruned_with_the_logs(): void
    {
        WidgetUsage::record('dice', 'view');
        $this->travel(40)->days();
        WidgetUsage::record('dice', 'view');

        $this->artisan('nina:prune-logs', ['--days' => 30])->assertSuccessful();

        $this->assertSame([now()->toDateTimeString()], Usage::pluck('created_at')->map->toDateTimeString()->all());
    }

    public function test_the_admin_area_shows_the_newest_first(): void
    {
        WidgetUsage::record('dice', 'view', null, '/older');
        $this->travel(1)->hour();
        WidgetUsage::record('dice', 'view', null, '/newer');

        $rows = $this->actingAs($this->user(['level' => 4]))->panel('/admin/widget-usage')['records']['data'];

        $this->assertSame(['/newer', '/older'], array_column(array_column($rows, 'cells'), 'path'));
    }

    public function test_the_admin_area_can_show_only_today(): void
    {
        WidgetUsage::record('dice', 'view', null, '/yesterday');
        $this->travel(1)->day();
        WidgetUsage::record('dice', 'view', null, '/today');

        $this->actingAs($this->user(['level' => 4]))->assertPanelSees('/admin/widget-usage?filter=today', ['/today'], ['/yesterday']);
    }
}
