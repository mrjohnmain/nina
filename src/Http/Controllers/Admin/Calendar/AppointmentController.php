<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin\Calendar;

use MrJohnMain\Nina\Http\Controllers\Admin\NestedResourceController;

class AppointmentController extends NestedResourceController
{
    protected const PARENT = \MrJohnMain\Nina\Models\Calendar::class;

    protected const RELATION = 'appointments';

    protected const SEARCHED = ['name'];

    protected const DATE_FORMAT = 'Y-m-d\TH:i';

    protected $default_sort_column = 'start_at';
    protected $default_sort_direction = 'desc';

    protected function getRouteName() {
        return 'calendar.appointment';
    }

    protected function getRequestClassName() {
        return \MrJohnMain\Nina\Http\Requests\Calendar\Appointment::class;
    }

    protected function back() {
        return ['Calendars', route('admin.calendar.index')];
    }

    protected function tabs($appointment = null) {
        return $appointment ? [] : [$this->tab('Details', route('admin.calendar.edit', $this->parent->id)), $this->tab('Appointments', $this->to('index'), true)];
    }

    protected function filters() {
        return ['coming' => ['Coming up', fn($query) => $query->where('end_at', '>=', now())]] + parent::filters();
    }

    protected function columns() {
        return [
            ['key' => 'name', 'label' => 'Name'],
            ['key' => 'start_at', 'label' => 'Starts', 'type' => 'datetime'],
            ['key' => 'end_at', 'label' => 'Ends', 'type' => 'datetime'],
            ['key' => 'repeats', 'label' => 'Repeats', 'sortable' => false, 'value' => fn($appointment) => $appointment->recur_weekly ? 'Weekly' : ($appointment->recur_monthly ? 'Monthly' : 'No')],
            ['key' => 'bookings_sum_places', 'label' => 'Booked to come', 'type' => 'number', 'order' => 'bookings_sum_places', 'value' => fn($appointment) => $appointment->bookable ? (int) $appointment->bookings_sum_places : null],
            ['key' => 'active', 'label' => 'Active', 'type' => 'boolean'],
        ];
    }

    protected function query() {
        return parent::query()->withSum(['bookings' => fn($bookings) => $bookings->where('occurs_at', '>=', now())], 'places');
    }

    protected function sections($appointment) {
        return [
            ['title' => 'Appointment', 'fields' => [
                $this->field('name', 'Name', 'text', $appointment->name, ['required' => true]),
                $this->field('start_at', 'Starts', 'datetime-local', $appointment->start_at?->format(self::DATE_FORMAT), ['required' => true, 'half' => true]),
                $this->field('end_at', 'Ends', 'datetime-local', $appointment->end_at?->format(self::DATE_FORMAT), ['required' => true, 'half' => true]),
                $this->field('content', 'Description', 'richtext', $appointment->content),
            ]],
            ['title' => 'Repeats', 'aside' => true, 'fields' => [
                $this->field('recur_weekly', 'Every week', 'switch', (bool) $appointment->recur_weekly),
                $this->field('recur_monthly', 'Every month', 'switch', (bool) $appointment->recur_monthly),
            ]],
            ['title' => 'Bookings', 'aside' => true, 'note' => $this->bookingsNote($appointment), 'fields' => [
                $this->field('bookable', 'Take bookings', 'switch', (bool) $appointment->bookable, ['help' => 'On its page, and wherever Widget::booking(' . ($appointment->id ?: 'its ID') . ') is.']),
                $this->field('capacity', 'Places at each time', 'number', $appointment->capacity, ['min' => 1, 'step' => 1, 'help' => 'Leave empty for no limit.', 'when' => ['field' => 'bookable', 'in' => [true]]]),
            ]],
            $this->activeSection($appointment, null, true),
        ];
    }

    /**
     * Who has booked the times still to come, as the form shows nothing else of them
     * @return string|null
     */
    protected function bookingsNote($appointment) {
        if(!$appointment->exists) {
            return null;
        }

        $bookings = $appointment->bookings()->where('occurs_at', '>=', now())->orderBy('occurs_at')->orderBy('id')->get();

        return $bookings->isEmpty() ? 'Nothing is booked yet.' : $bookings->groupBy(fn($booking) => $booking->occurs_at->format('j M Y, H:i'))
            ->map(fn($group, $time) => $time . ' (' . $group->sum('places') . '): ' . $group->map(fn($booking) => $booking->name . ' <' . $booking->email . '>' . ($booking->places > 1 ? ' x' . $booking->places : ''))->implode(', '))
            ->implode("\n");
    }

    /** Deleting it cancels bookings still to come, and emails the people who made them */
    protected function deleteWarning($appointment) {
        $people = \MrJohnMain\Nina\Models\AppointmentBooking::whereIn('appointment_id', [$appointment->id])->where('occurs_at', '>=', now())->count();

        return $people ? trans_choice('nina::booking.delete-warning', $people) : null;
    }
}
