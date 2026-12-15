<?php

namespace MrJohnMain\Nina\Tests\Feature;

use Carbon\Carbon;
use MrJohnMain\Nina\Models\Appointment;
use MrJohnMain\Nina\Models\Calendar;
use MrJohnMain\Nina\Tests\FeatureTestCase;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * Calendars' pages, their events feed and how appointments repeat
 */
class CalendarTest extends FeatureTestCase
{
    private const INERTIA = ['X-Inertia' => 'true', 'X-Requested-With' => 'XMLHttpRequest', 'Accept' => 'text/html, application/xhtml+xml'];

    private function calendar(array $attributes = []): Calendar
    {
        return Calendar::create($attributes + ['name' => 'Events', 'reference' => 'events', 'active' => true]);
    }

    private function appointment(Calendar $calendar, array $attributes = []): Appointment
    {
        return $calendar->appointments()->create($attributes + ['name' => 'Fair', 'start_at' => '2030-01-07 10:00', 'end_at' => '2030-01-07 12:00', 'active' => true]);
    }

    /** The start of each occurrence between two times, as Y-m-d H:i */
    private function starts(Appointment $appointment, string $from, string $to): array
    {
        return $appointment->occurrencesBetween(Carbon::parse($from), Carbon::parse($to))->map(fn ($occurrence) => $occurrence[0]->format('Y-m-d H:i'))->all();
    }

    private function feed(string $calendar, string $start, string $end)
    {
        return $this->getJson('/calendar/'.$calendar.'/events?'.http_build_query(['start' => $start, 'end' => $end]));
    }

    // Repeats

    public function test_a_one_off_appointment_happens_once_when_in_range(): void
    {
        $fair = $this->appointment($this->calendar());

        $this->assertSame(['2030-01-07 10:00'], $this->starts($fair, '2030-01-01', '2030-02-01'));
    }

    public function test_a_one_off_appointment_outside_the_range_does_not_happen(): void
    {
        $fair = $this->appointment($this->calendar());

        $this->assertSame([], $this->starts($fair, '2030-02-01', '2030-03-01'));
    }

    public function test_an_appointment_still_running_at_the_start_of_the_range_is_included(): void
    {
        $fair = $this->appointment($this->calendar());

        $this->assertSame(['2030-01-07 10:00'], $this->starts($fair, '2030-01-07 11:00', '2030-01-08'));
    }

    public function test_an_appointment_ending_as_the_range_starts_is_left_out(): void
    {
        $fair = $this->appointment($this->calendar());

        $this->assertSame([], $this->starts($fair, '2030-01-07 12:00', '2030-01-08'));
    }

    public function test_an_appointment_starting_as_the_range_ends_is_left_out(): void
    {
        $fair = $this->appointment($this->calendar());

        $this->assertSame([], $this->starts($fair, '2030-01-01', '2030-01-07 10:00'));
    }

    public function test_an_appointment_without_an_end_is_a_moment(): void
    {
        $fair = $this->appointment($this->calendar(), ['end_at' => null]);

        $this->assertSame([['2030-01-07 10:00', null]], $fair->occurrencesBetween(Carbon::parse('2030-01-07 10:00'), Carbon::parse('2030-01-08'))->map(fn ($occurrence) => [$occurrence[0]->format('Y-m-d H:i'), $occurrence[1]])->all());
    }

    public function test_an_appointment_without_a_start_never_happens(): void
    {
        $fair = new Appointment(['name' => 'Fair']);

        $this->assertSame([], $this->starts($fair, '2000-01-01', '2100-01-01'));
    }

    public function test_a_weekly_appointment_happens_each_week_of_the_range(): void
    {
        $fair = $this->appointment($this->calendar(), ['recur_weekly' => true]);

        $this->assertSame(['2030-03-04 10:00', '2030-03-11 10:00', '2030-03-18 10:00', '2030-03-25 10:00'], $this->starts($fair, '2030-03-01', '2030-04-01'));
    }

    public function test_a_weekly_appointment_does_not_happen_before_it_starts(): void
    {
        $fair = $this->appointment($this->calendar(), ['recur_weekly' => true]);

        $this->assertSame(['2030-01-07 10:00', '2030-01-14 10:00'], $this->starts($fair, '2029-12-01', '2030-01-15'));
    }

    public function test_a_weekly_appointment_years_on_is_found_without_stepping_through_each_week(): void
    {
        $fair = $this->appointment($this->calendar(), ['recur_weekly' => true]);

        $this->assertSame(['2050-01-03 10:00'], $this->starts($fair, '2050-01-01', '2050-01-04'));
    }

    public function test_a_weekly_appointment_running_into_the_range_is_included(): void
    {
        $fair = $this->appointment($this->calendar(), ['recur_weekly' => true, 'end_at' => '2030-01-09 10:00']);

        $this->assertSame(['2030-01-14 10:00', '2030-01-21 10:00'], $this->starts($fair, '2030-01-15', '2030-01-22'));
    }

    public function test_a_monthly_appointment_happens_each_month(): void
    {
        $fair = $this->appointment($this->calendar(), ['recur_monthly' => true]);

        $this->assertSame(['2030-02-07 10:00', '2030-03-07 10:00', '2030-04-07 10:00'], $this->starts($fair, '2030-02-01', '2030-05-01'));
    }

    public function test_a_monthly_appointment_on_the_31st_falls_on_the_last_day_of_shorter_months(): void
    {
        $fair = $this->appointment($this->calendar(), ['recur_monthly' => true, 'start_at' => '2030-01-31 10:00', 'end_at' => '2030-01-31 11:00']);

        $this->assertSame(['2030-02-28 10:00', '2030-03-31 10:00', '2030-04-30 10:00'], $this->starts($fair, '2030-02-01', '2030-05-01'));
    }

    public function test_weekly_wins_when_both_repeats_are_set(): void
    {
        $fair = $this->appointment($this->calendar(), ['recur_weekly' => true, 'recur_monthly' => true]);

        $this->assertSame('week', $fair->repeats);
    }

    public function test_only_appointments_in_range_or_repeating_are_fetched(): void
    {
        $calendar = $this->calendar();
        $this->appointment($calendar, ['name' => 'Past', 'start_at' => '2029-01-01 10:00', 'end_at' => '2029-01-01 11:00']);
        $this->appointment($calendar, ['name' => 'Future', 'start_at' => '2031-01-01 10:00', 'end_at' => '2031-01-01 11:00']);
        $this->appointment($calendar, ['name' => 'Weekly', 'start_at' => '2029-01-01 10:00', 'end_at' => '2029-01-01 11:00', 'recur_weekly' => true]);
        $this->appointment($calendar, ['name' => 'Moment', 'start_at' => '2030-01-02 10:00', 'end_at' => null]);
        $this->appointment($calendar, ['name' => 'Earlier moment', 'start_at' => '2029-12-31 10:00', 'end_at' => null]);

        $fetched = Appointment::between(Carbon::parse('2030-01-01'), Carbon::parse('2030-02-01'))->orderBy('name')->pluck('name')->all();

        $this->assertSame(['Moment', 'Weekly'], $fetched);
    }

    // The events feed

    public function test_the_feed_lists_each_occurrence_in_order_with_a_link(): void
    {
        $calendar = $this->calendar();
        $fair = $this->appointment($calendar, ['recur_weekly' => true]);
        $this->appointment($calendar, ['name' => 'Talk', 'start_at' => '2030-01-08 09:00', 'end_at' => '2030-01-08 09:30']);

        $this->feed('events', '2030-01-06T00:00:00Z', '2030-01-20T00:00:00Z')->assertOk()->assertExactJson([
            ['id' => $fair->id, 'groupId' => 'appointment-'.$fair->id, 'title' => 'Fair', 'start' => '2030-01-07T10:00:00+00:00', 'end' => '2030-01-07T12:00:00+00:00', 'url' => url("/calendar/$calendar->id/appointment/$fair->id")],
            ['id' => $fair->id + 1, 'title' => 'Talk', 'start' => '2030-01-08T09:00:00+00:00', 'end' => '2030-01-08T09:30:00+00:00', 'url' => url("/calendar/$calendar->id/appointment/".($fair->id + 1))],
            ['id' => $fair->id, 'groupId' => 'appointment-'.$fair->id, 'title' => 'Fair', 'start' => '2030-01-14T10:00:00+00:00', 'end' => '2030-01-14T12:00:00+00:00', 'url' => url("/calendar/$calendar->id/appointment/$fair->id")],
        ]);
    }

    public function test_the_feed_leaves_out_inactive_appointments(): void
    {
        $this->appointment($this->calendar(), ['active' => false]);

        $this->feed('events', '2030-01-01', '2030-02-01')->assertOk()->assertExactJson([]);
    }

    public function test_the_feed_reads_a_range_in_another_time_zone_in_the_sites_own(): void
    {
        $this->appointment($this->calendar());

        // 10:00 to 12:00 UTC is 11:00 to 13:00 in Paris, so a Paris range from 12:30 still catches its end
        $this->feed('events', '2030-01-07T12:30:00+01:00', '2030-01-07T23:00:00+01:00')->assertOk()->assertJsonCount(1);
    }

    public function test_the_feed_finds_a_calendar_by_id(): void
    {
        $calendar = $this->calendar();
        $this->appointment($calendar);

        $this->feed((string) $calendar->id, '2030-01-01', '2030-02-01')->assertOk()->assertJsonCount(1);
    }

    public function test_the_feed_needs_a_range(): void
    {
        $this->calendar();

        $this->getJson('/calendar/events/events')->assertUnprocessable()->assertJsonValidationErrors(['start', 'end']);
    }

    public function test_the_feed_needs_the_end_after_the_start(): void
    {
        $this->calendar();

        $this->feed('events', '2030-02-01', '2030-01-01')->assertUnprocessable()->assertJsonValidationErrors('end');
    }

    public function test_the_feed_refuses_too_long_a_range(): void
    {
        $this->calendar();

        $this->feed('events', '2030-01-01', '2032-01-01')->assertUnprocessable()->assertJsonValidationErrors('end');
    }

    public function test_the_feed_of_an_inactive_calendar_is_hidden_from_guests(): void
    {
        $this->calendar(['active' => false]);

        $this->feed('events', '2030-01-01', '2030-02-01')->assertNotFound();
    }

    public function test_the_feed_of_an_inactive_calendar_is_open_to_its_owner(): void
    {
        $owner = $this->user();
        $this->calendar(['active' => false, 'user_id' => $owner->id]);

        $this->actingAs($owner)->feed('events', '2030-01-01', '2030-02-01')->assertOk();
    }

    public function test_a_google_calendar_has_no_feed(): void
    {
        $this->calendar(['google' => true, 'google_calendar_id' => 'team@group.calendar.google.com']);

        $this->feed('events', '2030-01-01', '2030-02-01')->assertNotFound();
    }

    public function test_a_missing_calendar_has_no_feed(): void
    {
        $this->feed('nothing', '2030-01-01', '2030-02-01')->assertNotFound();
    }

    // Pages

    public function test_a_calendar_page_embeds_its_feed(): void
    {
        $this->calendar();

        $this->get('/calendar/events')->assertOk()->assertSee('data-nina-calendar', false)->assertSee(e(json_encode(url('/calendar/events/events'))), false);
    }

    public function test_a_google_calendar_page_embeds_google(): void
    {
        $this->calendar(['google' => true, 'google_calendar_id' => 'team@group.calendar.google.com', 'google_api_key' => 'key-1']);

        $this->get('/calendar/events')->assertOk()->assertSee('team@group.calendar.google.com', false)->assertSee('key-1', false);
    }

    public function test_a_google_calendar_uses_the_sites_key_when_it_has_none(): void
    {
        config(['nina.calendar.google-api-key' => 'site-key']);

        $this->assertSame('site-key', $this->calendar(['google' => true])->embedOptions()['google']['apiKey']);
    }

    public function test_a_google_calendars_own_key_wins(): void
    {
        config(['nina.calendar.google-api-key' => 'site-key']);

        $this->assertSame('own-key', $this->calendar(['google' => true, 'google_api_key' => 'own-key'])->embedOptions()['google']['apiKey']);
    }

    public function test_the_calendar_list_embeds_each_active_calendar(): void
    {
        $this->calendar();
        $this->calendar(['name' => 'Hidden', 'reference' => 'hidden', 'active' => false]);

        $this->get('/calendar')->assertOk()->assertSee('Events')->assertDontSee('Hidden');
    }

    public function test_an_inactive_calendar_page_is_hidden_from_guests(): void
    {
        $this->calendar(['active' => false]);

        $this->get('/calendar/events')->assertNotFound();
    }

    public function test_an_inactive_calendar_page_is_open_to_admins(): void
    {
        $this->calendar(['active' => false]);

        $this->actingAs($this->user(['level' => 4]))->get('/calendar/events')->assertOk();
    }

    public function test_an_appointment_page_is_open_to_everyone(): void
    {
        $calendar = $this->calendar();
        $fair = $this->appointment($calendar, ['content' => '<p>Bring a coat</p>', 'recur_monthly' => true]);

        $this->get("/calendar/$calendar->id/appointment/$fair->id")->assertOk()->assertSee('Fair')->assertSee('Bring a coat')->assertSee('Every month')->assertSee('7 Jan 2030, 10:00');
    }

    public function test_an_inactive_appointment_page_is_hidden_from_guests(): void
    {
        $calendar = $this->calendar();
        $fair = $this->appointment($calendar, ['active' => false]);

        $this->get("/calendar/$calendar->id/appointment/$fair->id")->assertNotFound();
    }

    public function test_an_inactive_appointment_page_is_open_to_admins(): void
    {
        $calendar = $this->calendar();
        $fair = $this->appointment($calendar, ['active' => false]);

        $this->actingAs($this->user(['level' => 4]))->get("/calendar/$calendar->id/appointment/$fair->id")->assertOk();
    }

    public function test_an_appointment_of_another_calendar_has_no_page_here(): void
    {
        $fair = $this->appointment($this->calendar());
        $other = $this->calendar(['name' => 'Other', 'reference' => 'other']);

        $this->get("/calendar/$other->id/appointment/$fair->id")->assertNotFound();
    }

    public function test_the_appointment_list_shows_active_appointments_in_time_order(): void
    {
        $calendar = $this->calendar();
        $this->appointment($calendar, ['name' => 'Later', 'start_at' => '2030-02-01 10:00', 'end_at' => '2030-02-01 11:00']);
        $this->appointment($calendar, ['name' => 'Sooner']);
        $this->appointment($calendar, ['name' => 'Cancelled', 'active' => false]);

        $this->get('/calendar/events/appointment')->assertOk()->assertSeeInOrder(['Sooner', 'Later'])->assertDontSee('Cancelled');
    }

    public function test_the_appointment_list_says_when_there_are_none(): void
    {
        $this->calendar();

        $this->get('/calendar/events/appointment')->assertOk()->assertSee('There is nothing in this calendar yet.');
    }

    public function test_the_appointment_list_of_an_inactive_calendar_is_hidden(): void
    {
        $this->calendar(['active' => false]);

        $this->get('/calendar/events/appointment')->assertNotFound();
    }

    // Saving in the admin area

    public static function invalidAppointments(): array
    {
        return [
            'an end before the start' => [['start_at' => '2030-01-02T10:00', 'end_at' => '2030-01-01T10:00'], 'end_at'],
            'a start that is not a date' => [['start_at' => 'soon', 'end_at' => '2030-01-01T10:00'], 'start_at'],
        ];
    }

    #[DataProvider('invalidAppointments')]
    public function test_an_appointment_needs_sensible_times(array $input, string $error): void
    {
        $calendar = $this->calendar();

        $this->actingAs($this->user(['level' => 4]))
            ->post("/admin/calendar/$calendar->id/appointment", $input + ['name' => 'Fair', 'active' => true], self::INERTIA)
            ->assertSessionHasErrors($error);
    }

    public function test_a_google_calendar_needs_its_id(): void
    {
        $this->actingAs($this->user(['level' => 4]))
            ->post('/admin/calendar', ['name' => 'Team', 'reference' => 'team', 'google' => true, 'google_api_key' => 'key'], self::INERTIA)
            ->assertSessionHasErrors('google_calendar_id');
    }

    public function test_a_google_calendar_needs_a_key_when_the_site_has_none(): void
    {
        $this->actingAs($this->user(['level' => 4]))
            ->post('/admin/calendar', ['name' => 'Team', 'reference' => 'team', 'google' => true, 'google_calendar_id' => 'team@group.calendar.google.com'], self::INERTIA)
            ->assertSessionHasErrors('google_api_key');
    }

    public function test_a_google_calendar_can_use_the_sites_key(): void
    {
        config(['nina.calendar.google-api-key' => 'site-key']);

        $this->actingAs($this->user(['level' => 4]))
            ->post('/admin/calendar', ['name' => 'Team', 'reference' => 'team', 'google' => true, 'google_calendar_id' => 'team@group.calendar.google.com'], self::INERTIA)
            ->assertSessionHasNoErrors();
    }

    // Found in review

    public function test_a_weekly_appointment_keeps_its_clock_time_when_the_clocks_change(): void
    {
        config(['app.timezone' => 'Europe/London']);
        date_default_timezone_set('Europe/London');
        $this->appointment($this->calendar(), ['recur_weekly' => true, 'start_at' => '2030-03-18 10:00', 'end_at' => '2030-03-18 12:00']);

        $this->feed('events', '2030-03-24T00:00:00Z', '2030-04-07T00:00:00Z')->assertOk()->assertJsonPath('0.start', '2030-03-25T10:00:00+00:00')->assertJsonPath('1.start', '2030-04-01T10:00:00+01:00');
    }

    public function test_calendars_show_times_in_the_sites_zone(): void
    {
        config(['app.timezone' => 'Europe/London']);

        $this->assertSame('Europe/London', $this->calendar()->embedOptions()['timeZone']);
    }

    public function test_the_appointment_list_leaves_out_what_has_finished(): void
    {
        $this->travelTo('2030-01-10 09:00');
        $calendar = $this->calendar();
        $this->appointment($calendar, ['name' => 'Finished']);
        $this->appointment($calendar, ['name' => 'Still repeating', 'recur_weekly' => true]);
        $this->appointment($calendar, ['name' => 'To come', 'start_at' => '2030-02-01 10:00', 'end_at' => '2030-02-01 11:00']);

        $this->get('/calendar/events/appointment')->assertOk()->assertSee('Still repeating')->assertSee('To come')->assertDontSee('Finished');
    }
}
