<?php

namespace MrJohnMain\Nina\Tests\Feature;

use Illuminate\Http\Request;
use MrJohnMain\Nina\Library\Widget;
use MrJohnMain\Nina\Models\Calendar;
use MrJohnMain\Nina\Models\Form;
use MrJohnMain\Nina\Tests\FeatureTestCase;
use MrJohnMain\Nina\Widgets\Calendar as CalendarWidget;
use MrJohnMain\Nina\Widgets\Qr;
use MrJohnMain\Nina\Widgets\Timer;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * Finding, drawing and posting to widgets
 */
class WidgetTest extends FeatureTestCase
{
    // Finding widgets

    public function test_a_type_finds_ninas_widget(): void
    {
        $this->assertSame(Timer::class, Widget::className('timer'));
    }

    public static function unsafeTypes(): array
    {
        return [
            'a path' => ['..\\..\\Models\\User'],
            'a namespace' => ['Models\\User'],
            'nothing' => [''],
            'a number first' => ['1timer'],
            'not a string' => [['timer']],
        ];
    }

    #[DataProvider('unsafeTypes')]
    public function test_a_type_must_be_a_plain_name(mixed $type): void
    {
        $this->assertNull(Widget::className($type));
    }

    public function test_a_class_that_is_not_a_widget_is_never_used(): void
    {
        // NINA has a Form model and a Form widget, but no Basket widget
        $this->assertNull(Widget::className('basket'));
    }

    public function test_an_unknown_widget_draws_nothing(): void
    {
        $this->assertFalse(Widget::nothing());
    }

    public function test_an_unknown_widget_takes_no_post(): void
    {
        $this->post('/widget/nothing')->assertNotFound();
    }

    public function test_an_unsafe_type_takes_no_post(): void
    {
        $this->post('/widget/'.rawurlencode('..\\User'))->assertNotFound();
    }

    public function test_widgets_take_posts_without_the_form_component(): void
    {
        config(['nina.components.form' => false]);

        $this->post('/widget/timer')->assertNotFound()->assertDontSee('component');
    }

    // Timer

    public function test_the_timer_draws_its_store(): void
    {
        $this->assertStringContainsString('data-nina-timer="project-a"', Widget::timer('Project A'));
    }

    public function test_the_timer_has_a_default_store(): void
    {
        $this->assertStringContainsString('data-nina-timer="default"', Widget::timer());
    }

    public function test_the_timer_draws_its_template_and_labels(): void
    {
        $html = Widget::timer();

        $this->assertTrue(str_contains($html, '<template data-timer-template>') && str_contains($html, 'data-stop-label="Stop"') && str_contains($html, 'The timer needs JavaScript.'));
    }

    public function test_the_timer_takes_no_post(): void
    {
        $this->assertFalse(Timer::load('a')->process(Request::create('/widget/timer', 'POST')));
    }

    // Calendar

    public function test_the_calendar_widget_draws_a_calendar_by_reference(): void
    {
        Calendar::create(['name' => 'Events', 'reference' => 'events', 'active' => true]);

        $this->assertStringContainsString(e(json_encode(url('/calendar/events/events'))), Widget::calendar('events'));
    }

    public function test_the_calendar_widget_draws_a_calendar_by_id(): void
    {
        $calendar = Calendar::create(['name' => 'Events', 'reference' => 'events', 'active' => true]);

        $this->assertStringContainsString('nina-calendar-widget', Widget::calendar($calendar->id));
    }

    public function test_the_calendar_widget_leaves_out_inactive_calendars(): void
    {
        Calendar::create(['name' => 'Events', 'reference' => 'events', 'active' => false]);

        $this->assertFalse(Widget::calendar('events'));
    }

    public function test_the_calendar_widget_draws_a_stored_google_calendar(): void
    {
        Calendar::create(['name' => 'Team', 'reference' => 'team', 'active' => true, 'google' => true, 'google_calendar_id' => 'team@group.calendar.google.com', 'google_api_key' => 'key-1']);

        $this->assertStringContainsString('team@group.calendar.google.com', Widget::calendar('team'));
    }

    public function test_the_calendar_widget_draws_any_google_calendar_with_the_sites_key(): void
    {
        config(['nina.calendar.google-api-key' => 'site-key']);

        $this->assertStringContainsString(e(json_encode(['apiKey' => 'site-key', 'calendarId' => 'team@group.calendar.google.com', 'showTitle' => true])), Widget::calendar('team@group.calendar.google.com'));
    }

    public function test_the_calendar_widget_needs_the_sites_key_for_any_google_calendar(): void
    {
        $this->assertFalse(Widget::calendar('team@group.calendar.google.com'));
    }

    public function test_the_calendar_widget_works_for_google_without_the_calendar_component(): void
    {
        config(['nina.components.calendar' => false, 'nina.calendar.google-api-key' => 'site-key']);

        $this->assertStringContainsString('team@group.calendar.google.com', Widget::calendar('team@group.calendar.google.com'));
    }

    public function test_the_calendar_widget_takes_no_post(): void
    {
        Calendar::create(['name' => 'Events', 'reference' => 'events', 'active' => true]);

        $this->post('/widget/calendar/events')->assertNotFound();
    }

    public function test_the_calendar_widget_process_returns_nothing(): void
    {
        $this->assertFalse((new CalendarWidget)->process(Request::create('/', 'POST')));
    }

    // Form

    public function test_the_form_widget_draws_an_active_form(): void
    {
        Form::create(['user_id' => $this->user()->id, 'name' => 'Contact', 'reference' => 'contact', 'content' => '', 'captcha' => false, 'active' => true]);

        $this->assertStringContainsString('widget-form', Widget::form('contact'));
    }

    public function test_the_form_widget_leaves_out_an_inactive_form(): void
    {
        Form::create(['user_id' => $this->user()->id, 'name' => 'Contact', 'reference' => 'contact', 'content' => '', 'captcha' => false, 'active' => false]);

        $this->assertFalse(Widget::form('contact'));
    }

    public function test_an_inactive_form_takes_no_submissions(): void
    {
        $form = Form::create(['user_id' => $this->user()->id, 'name' => 'Contact', 'reference' => 'contact', 'content' => '', 'captcha' => false, 'active' => false]);

        $this->post('/widget/form/'.$form->id)->assertNotFound();
        $this->assertSame(0, $form->responses()->count());
    }

    // QR

    public function test_the_qr_widget_posts_to_its_route(): void
    {
        $this->assertStringContainsString('action="'.url('/widget/qr').'"', Widget::qr());
    }

    public function test_the_qr_widget_needs_a_captcha_outside_local(): void
    {
        $this->postJson('/widget/qr', ['url' => 'https://example.com'])->assertUnprocessable()->assertJsonValidationErrors('g-recaptcha-response');
    }

    public function test_the_qr_widget_makes_an_image(): void
    {
        $this->app->detectEnvironment(fn () => 'local');

        $this->assertNotEmpty((string) Qr::load()->process(Request::create('/widget/qr', 'POST', ['url' => 'https://example.com'])));
    }

    // Dice, checklist and notes, which live in the browser

    public function test_the_dice_start_with_what_they_are_given(): void
    {
        $this->assertStringContainsString('data-nina-dice="2d6+1d20"', Widget::dice('2D6+1d20'));
    }

    public function test_the_dice_keep_only_notation(): void
    {
        $this->assertStringContainsString('data-nina-dice="2d6"', Widget::dice('2d6"><script>'));
    }

    public function test_the_dice_offer_every_kind(): void
    {
        $html = Widget::dice();

        $this->assertSame([4, 6, 8, 10, 12, 20, 100], array_map('intval', preg_match_all('/data-dice-add="(\d+)"/', $html, $sides) ? $sides[1] : []));
    }

    public function test_the_checklist_draws_its_store(): void
    {
        $this->assertStringContainsString('data-nina-checklist="packing"', Widget::checklist('Packing'));
    }

    public function test_the_notes_draw_their_store(): void
    {
        $this->assertStringContainsString('data-nina-notes="default"', Widget::notes());
    }

    public function test_browser_widgets_take_no_post(): void
    {
        foreach (['dice', 'checklist', 'notes', 'countdown', 'opening-hours', 'map', 'feed'] as $type) {
            $this->post('/widget/'.$type)->assertNotFound();
        }
    }

    // Countdown

    public function test_the_countdown_counts_to_a_time_in_the_sites_zone(): void
    {
        config(['app.timezone' => 'Europe/Paris']);

        $this->assertStringContainsString('data-nina-countdown="2030-06-01T09:00:00+02:00"', Widget::countdown('2030-06-01 09:00'));
    }

    public function test_the_countdown_needs_a_time(): void
    {
        $this->assertFalse(Widget::countdown('next tuesday-ish'));
    }

    public function test_the_countdown_given_nothing_lets_visitors_make_their_own(): void
    {
        $this->assertStringContainsString('data-nina-countdowns="default"', Widget::countdown());
    }

    public function test_visitors_countdowns_can_be_kept_in_separate_sets(): void
    {
        $this->assertStringContainsString('data-nina-countdowns="kitchen"', Widget::countdown(null, ['list' => 'Kitchen']));
    }

    public function test_the_countdown_can_count_to_a_calendars_next_event(): void
    {
        $this->travelTo('2030-01-01 09:00');
        $calendar = Calendar::create(['name' => 'Events', 'reference' => 'events', 'active' => true]);
        $calendar->appointments()->create(['name' => 'Past', 'start_at' => '2029-12-01 10:00', 'end_at' => '2029-12-01 11:00', 'active' => true]);
        $calendar->appointments()->create(['name' => 'Fair', 'start_at' => '2030-01-07 10:00', 'end_at' => '2030-01-07 12:00', 'active' => true]);

        $html = Widget::countdown('calendar:events');

        $this->assertTrue(str_contains($html, 'data-nina-countdown="2030-01-07T10:00:00+00:00"') && str_contains($html, '<span class="nina-app-title">Fair</span>') && str_contains($html, 'href="'.url('/calendar/'.$calendar->id.'/appointment/2').'"'));
    }

    public function test_the_countdown_skips_an_event_already_started(): void
    {
        $this->travelTo('2030-01-07 11:00');
        $calendar = Calendar::create(['name' => 'Events', 'reference' => 'events', 'active' => true]);
        $calendar->appointments()->create(['name' => 'Fair', 'start_at' => '2030-01-07 10:00', 'end_at' => '2030-01-07 12:00', 'active' => true, 'recur_weekly' => true]);

        $this->assertStringContainsString('data-nina-countdown="2030-01-14T10:00:00+00:00"', Widget::countdown('calendar:events'));
    }

    public function test_the_countdown_needs_an_event_to_come(): void
    {
        Calendar::create(['name' => 'Events', 'reference' => 'events', 'active' => true]);

        $this->assertFalse(Widget::countdown('calendar:events'));
    }

    // Opening hours

    private function hours(string $content, string $reference = 'opening-hours'): void
    {
        \MrJohnMain\Nina\Models\Information::create(['name' => 'Hours', 'reference' => $reference, 'content' => $content, 'active' => true]);
    }

    public function test_opening_hours_give_the_week_and_zone(): void
    {
        $this->hours("Monday to Friday: 9 to 5\nWeekends: Closed");

        $html = Widget::openingHours();

        $this->assertTrue(str_contains($html, 'data-nina-hours="'.e(json_encode([[[540, 1020]], [[540, 1020]], [[540, 1020]], [[540, 1020]], [[540, 1020]], [], []])).'"') && str_contains($html, 'data-time-zone="UTC"'));
    }

    public function test_opening_hours_show_the_table_too(): void
    {
        $this->hours('Monday to Friday: 9 to 5');

        $this->assertStringContainsString('<th scope="row">Monday to Friday</th><td>9 to 5</td>', Widget::openingHours());
    }

    public function test_opening_hours_that_cannot_be_read_are_only_a_table(): void
    {
        $this->hours('By appointment');

        $html = Widget::openingHours();

        $this->assertTrue(str_contains($html, 'By appointment') && !str_contains($html, 'data-nina-hours'));
    }

    public function test_opening_hours_can_come_from_other_information(): void
    {
        $this->hours('Daily: 10 to 4', 'summer-hours');

        $this->assertStringContainsString('10 to 4', Widget::openingHours('summer-hours'));
    }

    public function test_opening_hours_need_some_hours(): void
    {
        $this->assertFalse(Widget::openingHours());
    }

    // Map

    public function test_a_map_of_coordinates_uses_openstreetmap_with_a_pin(): void
    {
        $this->assertStringContainsString(e('https://www.openstreetmap.org/export/embed.html?bbox=-0.1336%2C51.5004%2C-0.1216%2C51.5064&layer=mapnik&marker=51.5034%2C-0.1276'), Widget::map('51.5034, -0.1276'));
    }

    public function test_a_map_of_an_address_uses_google(): void
    {
        $this->assertStringContainsString(e('https://maps.google.com/maps?q=10+Downing+Street%2C+London&z=15&output=embed'), Widget::map('10 Downing Street, London'));
    }

    public function test_coordinates_off_the_earth_are_read_as_an_address(): void
    {
        $this->assertStringContainsString('maps.google.com', Widget::map('95, 200'));
    }

    public function test_a_map_links_to_a_bigger_one(): void
    {
        $this->assertStringContainsString(e('https://www.google.com/maps/search/?api=1&query=Leeds'), Widget::map('Leeds'));
    }

    public function test_a_map_uses_the_address_information_over_several_lines(): void
    {
        $this->hours("1 High Street\nLeeds", 'address');

        $this->assertStringContainsString('q=1+High+Street%2C+Leeds', Widget::map());
    }

    public function test_a_map_needs_somewhere(): void
    {
        $this->assertFalse(Widget::map());
    }

    public function test_a_map_address_cannot_break_out_of_the_page(): void
    {
        $this->assertStringNotContainsString('<script>', Widget::map('"><script>alert(1)</script>'));
    }

    // Feed

    private function newsPost(array $attributes = []): \MrJohnMain\Nina\Models\Post
    {
        return \MrJohnMain\Nina\Models\Post::withoutEvents(fn () => \MrJohnMain\Nina\Models\Post::create($attributes + ['user_id' => $this->user()->id, 'name' => 'News', 'reference' => uniqid('news'), 'content' => '<p>Something happened</p>', 'active' => true, 'published_at' => now()->subDay(), 'registered_only' => false]));
    }

    public function test_the_feed_lists_the_latest_first_with_a_summary(): void
    {
        $this->newsPost(['name' => 'Older', 'published_at' => now()->subWeek()]);
        $this->newsPost(['name' => 'Newer']);

        $html = Widget::feed('post');

        $this->assertTrue(strpos($html, 'Newer') < strpos($html, 'Older') && str_contains($html, 'Something happened'));
    }

    public function test_the_feed_leaves_out_what_guests_cannot_see(): void
    {
        $this->newsPost(['name' => 'Members only', 'registered_only' => true]);
        $this->newsPost(['name' => 'Not yet', 'published_at' => now()->addDay()]);
        $this->newsPost(['name' => 'Draft', 'active' => false]);

        $this->assertStringContainsString('Nothing here yet.', Widget::feed('post'));
    }

    public function test_the_feed_shows_members_their_own(): void
    {
        $this->newsPost(['name' => 'Members only', 'registered_only' => true]);
        $this->actingAs($this->user());

        $this->assertStringContainsString('Members only', Widget::feed('post'));
    }

    public function test_the_feed_is_limited(): void
    {
        config(['nina.widgets.feed-items' => 2]);
        foreach (range(1, 3) as $number) {
            $this->newsPost(['name' => 'Post '.$number]);
        }

        $this->assertSame(2, substr_count(Widget::feed('post'), 'class="nina-feed-item"'));
    }

    public function test_the_feed_can_keep_to_a_category(): void
    {
        $category = \MrJohnMain\Nina\Models\Category::withoutEvents(fn () => \MrJohnMain\Nina\Models\Category::create(['name' => 'Events', 'reference' => 'events', 'active' => true]));
        $this->newsPost(['name' => 'In it'])->categories()->attach($category);
        $this->newsPost(['name' => 'Not in it']);

        $html = Widget::feed('post:events');

        $this->assertTrue(str_contains($html, 'In it') && !str_contains($html, 'Not in it'));
    }

    public function test_the_feed_needs_a_known_type(): void
    {
        $this->assertFalse(Widget::feed('user'));
    }

    public function test_the_feed_needs_its_component(): void
    {
        config(['nina.components.post' => false]);

        $this->assertFalse(Widget::feed('post'));
    }

    // Captcha

    public function test_widgets_never_ask_for_a_captcha_locally(): void
    {
        config(['nina.widgets.captcha' => true]);
        $this->app->detectEnvironment(fn () => 'local');

        $this->assertFalse(Widget::captcha());
    }

    // Found in review

    public function test_the_form_widget_needs_the_form_component(): void
    {
        $form = Form::create(['user_id' => $this->user()->id, 'name' => 'Contact', 'reference' => 'contact', 'content' => '', 'captcha' => false, 'active' => true]);
        config(['nina.components.form' => false]);

        $this->assertFalse(Widget::form('contact'));
        $this->post('/widget/form/'.$form->id)->assertNotFound();
    }

    public function test_the_countdown_cannot_count_to_a_google_calendar(): void
    {
        Calendar::create(['name' => 'Team', 'reference' => 'team', 'active' => true, 'google' => true, 'google_calendar_id' => 'team@group.calendar.google.com']);

        $this->assertFalse(Widget::countdown('calendar:team'));
    }

    public function test_widget_element_ids_are_unique_when_one_is_shown_twice(): void
    {
        preg_match_all('/ id="([^"]+)"/', Widget::checklist('a').Widget::checklist('a').Widget::timer('a').Widget::timer('a').Widget::notes('a').Widget::notes('a'), $ids);

        $this->assertSame($ids[1], array_values(array_unique($ids[1])));
    }

    // Options

    public function test_the_dice_can_be_rolled_without_choosing(): void
    {
        $html = Widget::dice('2d6', ['choose' => false]);

        $this->assertTrue((bool) preg_match('/class="nina-dice-palette"[^>]*\shidden\s*>/', $html) && !str_contains($html, 'data-dice-clear'));
    }

    public function test_the_dice_offer_choosing_by_default(): void
    {
        $this->assertStringContainsString('data-dice-clear', Widget::dice('2d6'));
    }

    public function test_dice_without_choosing_need_some_dice(): void
    {
        $this->assertFalse(Widget::dice(null, ['choose' => false]));
    }

    public function test_options_reach_the_widget_through_render(): void
    {
        $this->assertStringContainsString('data-nina-countdowns="kitchen"', Widget::render('countdown', null, ['list' => 'kitchen']));
    }

    public function test_widgets_without_options_ignore_them(): void
    {
        $this->assertStringContainsString('data-nina-timer="a"', Widget::timer('a', ['anything' => true]));
    }

    public function test_notes_draw_a_list_and_an_editor(): void
    {
        $html = Widget::notes('ideas');

        $this->assertTrue(str_contains($html, 'data-notes-new') && str_contains($html, 'data-notes-list') && str_contains($html, 'data-notes-delete'));
    }

    // The look every widget shares

    public static function everyWidget(): array
    {
        return [
            'dice' => ['dice', null, 'Dice'],
            'timer' => ['timer', null, 'Time tracker'],
            'countdowns' => ['countdown', null, 'Timers'],
            'notes' => ['notes', null, 'Notes'],
            'checklist' => ['checklist', null, 'Checklist'],
            'map' => ['map', 'Leeds', 'Map'],
            'qr' => ['qr', null, 'QR code generator'],
        ];
    }

    #[DataProvider('everyWidget')]
    public function test_every_widget_is_an_app_with_a_title_bar(string $type, ?string $reference, string $title): void
    {
        $html = Widget::render($type, $reference);

        $this->assertTrue(str_contains($html, 'nina-app ') && str_contains($html, '<span class="nina-app-title">'.$title.'</span>'));
    }

    // Bringing their own scripts and styles

    private function fakeBuild(): void
    {
        $this->app->instance(\Illuminate\Foundation\Vite::class, new class extends \Illuminate\Foundation\Vite
        {
            public function __invoke($entrypoints, $buildDirectory = null)
            {
                return new \Illuminate\Support\HtmlString('<script type="module" src="/build/'.implode(',', (array) $entrypoints).'"></script>');
            }
        });
    }

    public function test_the_first_widget_brings_ninas_scripts_and_styles(): void
    {
        $this->fakeBuild();

        $this->assertStringStartsWith('<script type="module" src="/build/resources/js/nina-app.js"></script>', Widget::dice());
    }

    public function test_later_widgets_on_the_page_bring_nothing_more(): void
    {
        $this->fakeBuild();

        $html = Widget::dice().Widget::timer().Widget::notes();

        $this->assertSame(1, substr_count($html, '<script type="module"'));
    }

    public function test_a_widget_page_needs_nothing_from_its_layout(): void
    {
        $this->fakeBuild();
        \Illuminate\Support\Facades\Route::get('bare-widget', fn () => '<!doctype html><title>Bare</title>'.Widget::notes())->middleware('web');

        $this->get('/bare-widget')->assertOk()->assertSee('<script type="module" src="/build/resources/js/nina-app.js"></script>', false);
    }

    public function test_a_site_can_turn_bringing_them_off(): void
    {
        $this->fakeBuild();
        config(['nina.widgets.assets' => false]);

        $this->assertStringNotContainsString('<script', Widget::dice());
    }

    public function test_a_site_without_a_build_still_draws_widgets(): void
    {
        $this->app->instance(\Illuminate\Foundation\Vite::class, new class extends \Illuminate\Foundation\Vite
        {
            public function __invoke($entrypoints, $buildDirectory = null)
            {
                throw new \Illuminate\Foundation\ViteManifestNotFoundException('No build');
            }
        });

        $this->assertStringStartsWith('<div class="widget nina-app nina-dice"', ltrim(Widget::dice()));
    }
}
