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
            ['key' => 'active', 'label' => 'Active', 'type' => 'boolean'],
        ];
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
            $this->activeSection($appointment, null, true),
        ];
    }
}
