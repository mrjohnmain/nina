<?php

namespace MrJohnMain\Nina\Http\Controllers\Calendar;

use MrJohnMain\Nina\Models\Calendar;
use Illuminate\Http\Request;

class AppointmentController extends \MrJohnMain\Nina\Http\Controllers\Controller
{
    /**
     * Show the appointment listing
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request, $calendar_id)
    {
        $calendar = Calendar::findVisible($calendar_id) ?? abort(404);

        $view = view()->exists('calendar.appointment.index') ? view('calendar.appointment.index') : view('nina::calendar.appointment.index');

        return $view->with('title', $calendar->name)
                    ->with('calendar', $calendar)
                    ->with('appointments', ($calendar->authorised ? $calendar->appointments() : $calendar->activeAppointments())->toCome()->reorder('start_at')->get());
    }

    /**
     * Show an appointment
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function show(Request $request, $calendar_id, $appointment_id)
    {
        $calendar = Calendar::findVisible($calendar_id) ?? abort(404);
        $appointment = $calendar->appointments()->whereKey($appointment_id)->first()?->setRelation('calendar', $calendar);

        if(!$appointment?->visible) {
            abort(404);
        }

        $view = view()->exists('calendar.appointment.show') ? view('calendar.appointment.show') : view('nina::calendar.appointment.show');

        return $view->with('title', $appointment->name)
                    ->with('calendar', $calendar)
                    ->with('appointment', $appointment);
    }
}
