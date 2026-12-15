<?php

namespace MrJohnMain\Nina\Widgets;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use MrJohnMain\Nina\Library\Component;
use MrJohnMain\Nina\Models\Base;
use MrJohnMain\Nina\Interfaces\Widget;
use MrJohnMain\Nina\Models\Calendar as CalendarModel;

/**
 * A calendar from the admin area, by reference or ID, or any public Google calendar by its ID:
 * Widget::calendar('events') or Widget::calendar('team@group.calendar.google.com')
 *
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Calendar implements Widget {

    protected $calendar;

    /**
     * @param Base $calendar The calendar
     */
    public function __construct(?Base $calendar = null) {
        $this->calendar = $calendar;
    }

    /**
     * Nothing is sent to it, as its events come from the calendar.events route or from Google
     * @param Request $request Request
     * @return false
     */
    public function process(Request $request) {
        return false;
    }

    /**
     * @return string
     */
    public function render() {
        return view('nina::widget.calendar')
                    ->with('calendar', $this->calendar)
                    ->render();
    }

    /**
     * @param string $reference Reference or ID of a calendar, or the ID of a Google calendar
     * @return Widget|false
     */
    public static function load($reference) {
        // Only active calendars, as an embed shows the same thing to everyone, admins included
        $calendar = Component::enabled('calendar') ? CalendarModel::findActive($reference) : null;

        if($calendar) {
            return new self($calendar);
        }

        // Google calendar IDs are email addresses, which no reference can be
        if(is_string($reference) && str_contains($reference, '@') && config('nina.calendar.google-api-key')) {
            return new self(new CalendarModel(['name' => $reference, 'google' => true, 'google_calendar_id' => $reference, 'google_show_title' => true, 'active' => true]));
        }

        Log::warning('Calendar widget reference not found', ['calendar' => $reference]);

        return false;
    }
}
