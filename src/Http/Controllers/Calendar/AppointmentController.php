<?php

namespace MrJohnMain\Nina\Http\Controllers\Calendar;

use MrJohnMain\Nina\Models\Calendar;
use MrJohnMain\Nina\Models\Appointment;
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
        if($calendar = Calendar::find($calendar_id)) {

            $view = view()->exists('calendar.appointment.index') ? view('calendar.appointment.index') : view('nina::calendar.appointment.index');

            return $view->with('title', $calendar->title)
                            ->with('calendar', $calendar);
        }

        abort(404);
    }

    /**
     * Show an appointment
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function show(Request $request, $calendar_id, $appointment_id)
    {
        if($calendar = Calendar::find($calendar_id)) {

            if($appointment = $calendar->appointments()->where('appointments.id', $appointment_id)->first()) {

                if(!$appointment->isAuthorised())
                    abort(403);

                $view = view()->exists('calendar.appointment.show') ? view('calendar.appointment.show') : view('nina::calendar.appointment.show');

                return $view->with('title', $calendar->title)
                                ->with('calendar', $calendar)
                                ->with('appointment', $appointment);
            }

        }

        abort(404);
    }
}
