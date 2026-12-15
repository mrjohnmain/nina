<?php

namespace MrJohnMain\Nina\Tests\Feature;

use Illuminate\Support\Facades\Notification;
use MrJohnMain\Nina\Library\Widget;
use MrJohnMain\Nina\Models\Appointment;
use MrJohnMain\Nina\Models\Calendar;
use MrJohnMain\Nina\Notifications\Widget\Booking as BookingNotification;
use MrJohnMain\Nina\Notifications\Widget\BookingConfirmation;
use MrJohnMain\Nina\Tests\FeatureTestCase;

/**
 * Booking places at an appointment with Widget::booking()
 */
class BookingTest extends FeatureTestCase
{
    private const INERTIA = ['X-Inertia' => 'true', 'X-Requested-With' => 'XMLHttpRequest', 'Accept' => 'text/html, application/xhtml+xml'];

    private Calendar $calendar;

    protected function setUp(): void
    {
        parent::setUp();

        Notification::fake();
        $this->travelTo('2030-01-01 09:00');
        $this->calendar = Calendar::create(['name' => 'Events', 'reference' => 'events', 'active' => true]);
    }

    private function appointment(array $attributes = []): Appointment
    {
        return $this->calendar->appointments()->create($attributes + ['name' => 'Workshop', 'start_at' => '2030-01-07 10:00', 'end_at' => '2030-01-07 12:00', 'active' => true, 'bookable' => true, 'capacity' => 3]);
    }

    private function book(Appointment $appointment, array $input = [])
    {
        return $this->postJson('/widget/booking/'.$appointment->id, $input + ['occurs_at' => '2030-01-07T10:00:00+00:00', 'name' => 'Ada', 'email' => 'ada@example.com', 'places' => 1]);
    }

    // Showing

    public function test_the_form_offers_the_appointments_time_and_places_left(): void
    {
        $this->appointment();

        $this->assertStringContainsString('3 left', Widget::booking(Appointment::first()->id));
    }

    public function test_a_repeating_appointment_offers_its_next_times(): void
    {
        $this->appointment(['recur_weekly' => true, 'capacity' => null]);
        config(['nina.widgets.booking-dates' => 3]);

        $this->assertSame(3, substr_count(Widget::booking(Appointment::first()->id), '<option'));
    }

    public function test_times_already_past_are_not_offered(): void
    {
        $this->appointment(['start_at' => '2029-12-01 10:00', 'end_at' => '2029-12-01 11:00']);

        $this->assertStringContainsString('There are no dates to book', Widget::booking(Appointment::first()->id));
    }

    public function test_a_full_time_cannot_be_chosen(): void
    {
        $workshop = $this->appointment(['capacity' => 1]);
        $workshop->bookings()->create(['occurs_at' => '2030-01-07 10:00', 'name' => 'Ada', 'email' => 'ada@example.com', 'places' => 1]);

        $this->assertMatchesRegularExpression('/<option[^>]+disabled[^>]*>\s*Mon 7 Jan 2030, 10:00 &middot; Full/', Widget::booking($workshop->id));
    }

    public function test_an_appointment_not_taking_bookings_shows_nothing(): void
    {
        $this->assertFalse(Widget::booking($this->appointment(['bookable' => false])->id));
    }

    public function test_an_inactive_appointment_shows_nothing(): void
    {
        $this->assertFalse(Widget::booking($this->appointment(['active' => false])->id));
    }

    public function test_an_appointment_of_an_inactive_calendar_shows_nothing(): void
    {
        $workshop = $this->appointment();
        $this->calendar->update(['active' => false]);

        $this->assertFalse(Widget::booking($workshop->id));
    }

    public function test_the_appointments_page_has_the_form(): void
    {
        $workshop = $this->appointment();

        $this->get("/calendar/events/appointment/$workshop->id")->assertOk()->assertSee('name="occurs_at"', false);
    }

    public function test_the_appointments_page_has_no_form_unless_it_takes_bookings(): void
    {
        $workshop = $this->appointment(['bookable' => false]);

        $this->get("/calendar/events/appointment/$workshop->id")->assertOk()->assertDontSee('name="occurs_at"', false);
    }

    // Booking

    public function test_booking_stores_the_places(): void
    {
        $workshop = $this->appointment();

        $this->book($workshop, ['places' => 2])->assertOk()->assertJsonPath('message', 'Thank you, Ada. Your 2 places on Workshop at Monday 7 January 2030, 10:00 are booked, and we have emailed you to confirm.');
        $this->assertSame(1, $workshop->placesLeft($workshop->start_at));
    }

    public function test_the_booker_is_emailed(): void
    {
        $this->book($this->appointment());

        Notification::assertSentOnDemand(BookingConfirmation::class, fn ($notification, $channels, $notifiable) => $notifiable->routes['mail'] === 'ada@example.com');
    }

    public function test_whoever_is_notified_is_emailed(): void
    {
        $admin = $this->user(['level' => 4, 'notifications' => true]);

        $this->book($this->appointment());

        Notification::assertSentTo($admin, BookingNotification::class);
    }

    public function test_the_confirmation_says_what_and_when(): void
    {
        $this->book($this->appointment());
        $booking = Appointment::first()->bookings()->sole();

        $mail = (new BookingConfirmation($booking))->toMail(null);

        $this->assertSame(['This is to confirm your booking.', 'Workshop', 'Monday 7 January 2030, 10:00', '1 place'], array_map('strval', $mail->introLines));
    }

    public function test_one_place_is_booked_without_saying_how_many(): void
    {
        $workshop = $this->appointment();

        $this->book($workshop, ['places' => null])->assertOk();
        $this->assertSame(1, $workshop->bookings()->sole()->places);
    }

    public function test_a_repeat_is_booked_by_its_own_time(): void
    {
        $workshop = $this->appointment(['recur_weekly' => true]);

        $this->book($workshop, ['occurs_at' => '2030-01-14T10:00:00+00:00'])->assertOk();
        $this->assertSame([3, 2], [$workshop->placesLeft($workshop->start_at), $workshop->placesLeft($workshop->start_at->copy()->addWeek())]);
    }

    public function test_more_places_than_are_left_are_refused(): void
    {
        $workshop = $this->appointment(['capacity' => 2]);
        $workshop->bookings()->create(['occurs_at' => '2030-01-07 10:00', 'name' => 'Bob', 'email' => 'bob@example.com', 'places' => 1]);

        $this->book($workshop, ['places' => 2])->assertUnprocessable()->assertJsonValidationErrors(['places' => 'Only 1 place is left at this time.']);
    }

    public function test_an_appointment_without_a_capacity_has_no_limit(): void
    {
        $workshop = $this->appointment(['capacity' => null]);

        $this->book($workshop, ['places' => 10])->assertOk();
        $this->assertNull($workshop->placesLeft($workshop->start_at));
    }

    public function test_places_are_limited_for_one_booking(): void
    {
        config(['nina.widgets.booking-places' => 2]);

        $this->book($this->appointment(['capacity' => null]), ['places' => 3])->assertUnprocessable()->assertJsonValidationErrors('places');
    }

    public function test_the_same_email_cannot_book_the_same_time_twice(): void
    {
        $workshop = $this->appointment();
        $this->book($workshop)->assertOk();

        $this->book($workshop, ['name' => 'Ada again'])->assertUnprocessable()->assertJsonValidationErrors('email');
    }

    public function test_a_time_not_on_offer_is_refused(): void
    {
        $this->book($this->appointment(), ['occurs_at' => '2030-01-08T10:00:00+00:00'])->assertUnprocessable()->assertJsonValidationErrors(['occurs_at' => 'That time can no longer be booked.']);
    }

    public function test_a_time_that_is_not_a_time_is_refused(): void
    {
        $this->book($this->appointment(), ['occurs_at' => 'whenever'])->assertUnprocessable()->assertJsonValidationErrors('occurs_at');
    }

    public function test_a_name_and_email_are_needed(): void
    {
        $this->book($this->appointment(), ['name' => '', 'email' => 'not an email'])->assertUnprocessable()->assertJsonValidationErrors(['name', 'email']);
    }

    public function test_the_honeypot_books_nothing(): void
    {
        $workshop = $this->appointment();

        $this->book($workshop, ['hny' => 'spam'])->assertOk();
        $this->assertSame(0, $workshop->bookings()->count());
    }

    public function test_a_captcha_is_needed_when_turned_on(): void
    {
        config(['nina.widgets.captcha' => true]);

        $this->book($this->appointment())->assertUnprocessable()->assertJsonValidationErrors('g-recaptcha-response');
    }

    public function test_an_appointment_not_taking_bookings_cannot_be_booked(): void
    {
        $this->book($this->appointment(['bookable' => false]))->assertNotFound();
    }

    // The admin area

    public function test_bookings_can_be_turned_on_with_a_capacity(): void
    {
        $workshop = $this->appointment(['bookable' => false, 'capacity' => null]);

        $this->actingAs($this->user(['level' => 4]))
            ->put("/admin/calendar/{$this->calendar->id}/appointment/$workshop->id", ['name' => 'Workshop', 'start_at' => '2030-01-07T10:00', 'end_at' => '2030-01-07T12:00', 'bookable' => true, 'capacity' => 12, 'active' => true], self::INERTIA)
            ->assertSessionHasNoErrors();

        $this->assertSame([true, 12], [$workshop->fresh()->bookable, $workshop->fresh()->capacity]);
    }

    public function test_a_capacity_must_be_at_least_one(): void
    {
        $workshop = $this->appointment();

        $this->actingAs($this->user(['level' => 4]))
            ->put("/admin/calendar/{$this->calendar->id}/appointment/$workshop->id", ['name' => 'Workshop', 'start_at' => '2030-01-07T10:00', 'end_at' => '2030-01-07T12:00', 'bookable' => true, 'capacity' => 0], self::INERTIA)
            ->assertSessionHasErrors('capacity');
    }

    public function test_the_admin_form_lists_who_has_booked(): void
    {
        $workshop = $this->appointment();
        $this->book($workshop, ['places' => 2]);

        $this->actingAs($this->user(['level' => 4]))->assertPanelSees("/admin/calendar/{$this->calendar->id}/appointment/$workshop->id/edit", ['7 Jan 2030, 10:00 (2): Ada <ada@example.com> x2']);
    }

    public function test_the_admin_table_counts_places_booked(): void
    {
        $workshop = $this->appointment();
        $this->book($workshop, ['places' => 2]);

        $row = $this->actingAs($this->user(['level' => 4]))->panel("/admin/calendar/{$this->calendar->id}/appointment")['records']['data'][0];

        $this->assertSame(2, $row['cells']['bookings_sum_places']);
    }

    // Found in review

    public function test_a_name_cannot_carry_links_into_emails(): void
    {
        $this->book($this->appointment(), ['name' => 'Hi [Reset your password](https://evil.example/x)'])->assertUnprocessable()->assertJsonValidationErrors('name');
    }

    public function test_the_same_email_in_capitals_cannot_book_the_same_time_twice(): void
    {
        $workshop = $this->appointment();
        $this->book($workshop)->assertOk();

        $this->book($workshop, ['email' => 'ADA@Example.com'])->assertUnprocessable()->assertJsonValidationErrors('email');
    }

    public function test_emails_are_kept_in_lower_case(): void
    {
        $workshop = $this->appointment();

        $this->book($workshop, ['email' => 'Ada@Example.com']);

        $this->assertSame('ada@example.com', $workshop->bookings()->sole()->email);
    }

    private function move(Appointment $appointment, array $input)
    {
        return $this->actingAs($this->user(['level' => 4]))->put("/admin/calendar/{$this->calendar->id}/appointment/$appointment->id", $input + ['name' => $appointment->name, 'start_at' => '2030-01-07T10:30', 'end_at' => '2030-01-07T12:30', 'bookable' => true, 'capacity' => $appointment->capacity, 'recur_weekly' => (bool) $appointment->recur_weekly, 'active' => true], self::INERTIA);
    }

    public function test_moving_an_appointment_moves_its_bookings(): void
    {
        $workshop = $this->appointment(['capacity' => 1]);
        $this->book($workshop);

        $this->move($workshop, [])->assertSessionHasNoErrors();

        $this->assertSame('2030-01-07 10:30:00', $workshop->bookings()->sole()->occurs_at->toDateTimeString());
    }

    public function test_a_moved_time_stays_full(): void
    {
        $workshop = $this->appointment(['capacity' => 1]);
        $this->book($workshop);
        $this->move($workshop, []);

        $this->book($workshop->fresh(), ['occurs_at' => '2030-01-07T10:30:00+00:00', 'email' => 'bob@example.com'])->assertUnprocessable()->assertJsonValidationErrors('places');
    }

    public function test_people_are_told_when_their_booking_moves(): void
    {
        $workshop = $this->appointment();
        $this->book($workshop);

        $this->move($workshop, []);

        Notification::assertSentOnDemand(\MrJohnMain\Nina\Notifications\Widget\BookingMoved::class, fn ($notification, $channels, $notifiable) => $notifiable->routes['mail'] === 'ada@example.com');
    }

    public function test_each_repeat_moves_to_its_own_new_time(): void
    {
        $workshop = $this->appointment(['recur_weekly' => true]);
        $this->book($workshop, ['occurs_at' => '2030-01-14T10:00:00+00:00']);

        $this->move($workshop, ['start_at' => '2030-01-08T09:00', 'end_at' => '2030-01-08T11:00', 'recur_weekly' => true]);

        $this->assertSame('2030-01-15 09:00:00', $workshop->bookings()->sole()->occurs_at->toDateTimeString());
    }

    public function test_how_it_repeats_cannot_change_while_people_have_booked(): void
    {
        $workshop = $this->appointment(['recur_weekly' => true]);
        $this->book($workshop);

        $this->move($workshop, ['start_at' => '2030-01-07T10:00', 'end_at' => '2030-01-07T12:00', 'recur_weekly' => false, 'recur_monthly' => true])->assertSessionHasErrors('recur_weekly');
    }

    public function test_past_bookings_stay_where_they_were(): void
    {
        $workshop = $this->appointment(['recur_weekly' => true]);
        $workshop->bookings()->create(['occurs_at' => '2029-12-31 10:00', 'name' => 'Old', 'email' => 'old@example.com', 'places' => 1]);

        $this->move($workshop, ['start_at' => '2030-01-07T11:00', 'end_at' => '2030-01-07T13:00', 'recur_weekly' => true]);

        $this->assertSame('2029-12-31 10:00:00', $workshop->bookings()->sole()->occurs_at->toDateTimeString());
    }

    public function test_the_booked_column_counts_only_times_to_come(): void
    {
        $workshop = $this->appointment(['recur_weekly' => true]);
        $workshop->bookings()->create(['occurs_at' => '2029-12-31 10:00', 'name' => 'Old', 'email' => 'old@example.com', 'places' => 4]);
        $this->book($workshop, ['places' => 2]);

        $this->assertSame(2, $this->actingAs($this->user(['level' => 4]))->panel("/admin/calendar/{$this->calendar->id}/appointment")['records']['data'][0]['cells']['bookings_sum_places']);
    }

    public function test_a_weekly_booking_keeps_its_clock_time_when_the_clocks_change(): void
    {
        config(['app.timezone' => 'Europe/London']);
        date_default_timezone_set('Europe/London');
        $this->travelTo(\Carbon\Carbon::parse('2030-03-20 09:00', 'Europe/London'));
        $workshop = $this->appointment(['recur_weekly' => true, 'start_at' => '2030-03-18 10:00', 'end_at' => '2030-03-18 12:00']);

        $this->book($workshop, ['occurs_at' => '2030-04-01T10:00:00+01:00'])->assertOk();

        $this->assertSame('2030-04-01 10:00:00', $workshop->bookings()->sole()->occurs_at->toDateTimeString());
    }

    public function test_closing_an_account_erases_bookings_in_any_case(): void
    {
        $workshop = $this->appointment();
        $workshop->bookings()->create(['occurs_at' => '2030-01-07 10:00', 'name' => 'Ada', 'email' => 'Ada@Example.com', 'places' => 1]);

        \MrJohnMain\Nina\Library\Erasure::forUser($this->user(['email' => 'ada@example.com']));

        $this->assertSame(0, $workshop->bookings()->count());
    }

    // Cancelling

    public function test_deleting_an_appointment_tells_everyone_booked_at_times_to_come(): void
    {
        $workshop = $this->appointment(['recur_weekly' => true]);
        $this->book($workshop);
        $this->book($workshop, ['occurs_at' => '2030-01-14T10:00:00+00:00', 'email' => 'bob@example.com']);

        $this->actingAs($this->user(['level' => 4]))->delete("/admin/calendar/{$this->calendar->id}/appointment/$workshop->id", [], self::INERTIA)->assertRedirect();

        Notification::assertSentOnDemandTimes(\MrJohnMain\Nina\Notifications\Widget\BookingCancelled::class, 2);
    }

    public function test_the_cancellation_says_what_and_when(): void
    {
        $workshop = $this->appointment();
        $this->book($workshop);
        $booking = $workshop->bookings()->sole();

        $mail = (new \MrJohnMain\Nina\Notifications\Widget\BookingCancelled($booking))->toMail(null);

        $this->assertSame(['Your booking for Workshop has been cancelled', ['Workshop has been cancelled, so your booking has been too. We are sorry for the trouble.', 'Monday 7 January 2030, 10:00', '1 place']], [$mail->subject, array_map('strval', $mail->introLines)]);
    }

    public function test_deleting_an_appointment_cancels_its_bookings_to_come(): void
    {
        $workshop = $this->appointment();
        $this->book($workshop);

        $workshop->delete();

        $this->assertSame(0, $workshop->bookings()->count());
    }

    public function test_bookings_already_past_are_kept_and_nobody_is_told(): void
    {
        $workshop = $this->appointment(['recur_weekly' => true]);
        $workshop->bookings()->create(['occurs_at' => '2029-12-31 10:00', 'name' => 'Old', 'email' => 'old@example.com', 'places' => 1]);

        $workshop->delete();

        Notification::assertNothingSent();
        $this->assertSame(1, $workshop->bookings()->count());
    }

    public function test_deleting_for_good_after_deleting_tells_nobody_twice(): void
    {
        $workshop = $this->appointment();
        $this->book($workshop);

        $workshop->delete();
        $workshop->forceDelete();

        Notification::assertSentOnDemandTimes(\MrJohnMain\Nina\Notifications\Widget\BookingCancelled::class, 1);
    }

    public function test_deleting_a_calendar_tells_everyone_booked_on_it(): void
    {
        $this->book($this->appointment());
        $this->book($this->appointment(['name' => 'Talk', 'start_at' => '2030-01-08 18:00', 'end_at' => '2030-01-08 19:00']), ['occurs_at' => '2030-01-08T18:00:00+00:00', 'email' => 'bob@example.com']);

        $this->actingAs($this->user(['level' => 4]))->delete("/admin/calendar/{$this->calendar->id}", [], self::INERTIA)->assertRedirect();

        Notification::assertSentOnDemandTimes(\MrJohnMain\Nina\Notifications\Widget\BookingCancelled::class, 2);
    }

    public function test_deleting_warns_how_many_bookings_will_be_cancelled(): void
    {
        $workshop = $this->appointment(['recur_weekly' => true]);
        $this->book($workshop);
        $this->book($workshop, ['occurs_at' => '2030-01-14T10:00:00+00:00', 'email' => 'bob@example.com']);
        $this->actingAs($this->user(['level' => 4]));

        $this->assertSame(
            array_fill(0, 2, 'The 2 bookings still to come will be cancelled, and their people emailed.'),
            [$this->panel("/admin/calendar/{$this->calendar->id}/appointment/$workshop->id/edit")['deleteWarning'], $this->panel("/admin/calendar/{$this->calendar->id}/edit")['deleteWarning']]
        );
    }

    public function test_deleting_without_bookings_warns_of_nothing_more(): void
    {
        $workshop = $this->appointment();

        $this->assertNull($this->actingAs($this->user(['level' => 4]))->panel("/admin/calendar/{$this->calendar->id}/appointment/$workshop->id/edit")['deleteWarning']);
    }

    public function test_deleting_from_the_list_warns_of_bookings_too(): void
    {
        $workshop = $this->appointment();
        $this->book($workshop);

        $row = $this->actingAs($this->user(['level' => 4]))->panel("/admin/calendar/{$this->calendar->id}/appointment")['records']['data'][0];

        $this->assertSame('The booking still to come will be cancelled, and its person emailed.', $row['deleteWarning']);
    }
}
