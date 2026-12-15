<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

class CalendarController extends ResourceController
{
    protected function query() {
        return parent::query()->withCount('appointments');
    }

    protected function columns() {
        return [
            ['key' => 'name', 'label' => 'Name'],
            ['key' => 'appointments_count', 'label' => 'Appointments', 'type' => 'number', 'order' => 'appointments_count', 'value' => fn($calendar) => $calendar->google ? null : $calendar->appointments_count],
            ['key' => 'google', 'label' => 'From Google', 'type' => 'boolean'],
            ['key' => 'active', 'label' => 'Active', 'type' => 'boolean'],
        ];
    }

    protected function tabs($calendar = null) {
        return $calendar ? [$this->tab('Details', $this->to('edit', $calendar), true), $this->tab('Appointments', route('admin.calendar.appointment.index', $calendar->id))] : [];
    }

    protected function sections($calendar) {
        $only_for_google = ['when' => ['field' => 'google', 'in' => [true]]];

        return [
            ['title' => 'Calendar', 'fields' => [
                ...$this->nameFields($calendar, 'Name', 'What it is called when it is embedded in other content.'),
                $this->field('content', 'Description', 'richtext', $calendar->content),
            ]],
            ['title' => 'Google', 'fields' => [
                $this->field('google', 'Show a Google calendar', 'switch', (bool) $calendar->google, ['help' => 'In place of appointments entered here.']),
                $this->field('google_api_key', 'Google API key', 'text', $calendar->google_api_key, $only_for_google),
                $this->field('google_calendar_id', 'Google calendar ID', 'text', $calendar->google_calendar_id, $only_for_google),
                $this->field('google_show_title', 'Show what each event is called', 'switch', (bool) $calendar->google_show_title, $only_for_google),
            ]],
            $this->siteFields($calendar),
            $this->activeSection($calendar),
        ];
    }

    protected function viewUrl($calendar) {
        return route('calendar.show', $calendar->id);
    }

    /** Deleting it cancels bookings still to come, and emails the people who made them */
    protected function deleteWarning($calendar) {
        $people = \MrJohnMain\Nina\Models\AppointmentBooking::whereIn('appointment_id', $calendar->appointments()->withTrashed()->select('appointments.id'))->where('occurs_at', '>=', now())->count();

        return $people ? trans_choice('nina::booking.delete-warning', $people) : null;
    }
}
