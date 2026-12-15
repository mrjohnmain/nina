<?php

namespace MrJohnMain\Nina\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use MrJohnMain\Nina\Models\Calendar;

class CalendarController extends Controller
{
    /**
     * Show the Calendar page.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request)
    {
        $view = view()->exists('calendar.index') ? view('calendar.index') : view('nina::calendar.index');

        return $view->with('title', 'Calendars')
                    ->with('calendars', Calendar::active()->get());
    }

    /**
     * Show the Calendar page.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function show(Request $request, $id)
    {
        $calendar = Calendar::findVisible($id) ?? abort(404);

        $name = $calendar->google ? 'calendar.google.show' : 'calendar.show';
        $view = view()->exists($name) ? view($name) : view('nina::' . $name);

        return $view->with('title', $calendar->name)
                    ->with('calendar', $calendar);
    }

    /**
     * A calendar's events between FullCalendar's start and end parameters
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function events(Request $request, $id)
    {
        $calendar = Calendar::findVisible($id);

        if(!$calendar || $calendar->google) {
            abort(404);
        }

        $range = $request->validate(['start' => 'required|date', 'end' => 'required|date|after:start']);

        // Stored times are in the application's zone, whatever zone the browser asks in
        $from = Carbon::parse($range['start'])->setTimezone(config('app.timezone'));
        $to = Carbon::parse($range['end'])->setTimezone(config('app.timezone'));

        $most = config('nina.calendar.max-range-days', 400);

        if($from->diffInDays($to) > $most) {
            throw ValidationException::withMessages(['end' => 'Ask for at most ' . $most . ' days at once.']);
        }

        return response()->json($calendar->eventsBetween($from, $to));
    }
}
