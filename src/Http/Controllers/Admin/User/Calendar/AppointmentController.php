<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin\Calendar;

use MrJohnMain\Nina\Models\Calendar;
use MrJohnMain\Nina\Http\Requests\Appointment as AppointmentRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AppointmentController extends \MrJohnMain\Nina\Http\Controllers\Controller
{
    /**
     * Show the calendar appointment listing.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request, $id)
    {
        if($calendar = Calendar::find($id)) {
            return view('nina::admin.calendar.appointment.index')
                        ->with('title', 'Calendar Options')
                        ->with('calendar', $calendar);
        }

        abort(404);
    }

    /**
     * Create new calendar appointment
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function create(Request $request, $id)
    {
        if($calendar = Calendar::find($id)) {

            return view('nina::admin.calendar.appointment.create')
                        ->with('calendar', $calendar);
        }

        abort(404);
    }

    /**
     * Update calendar appointment
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function store(AppointmentRequest $request, $calendar_id)
    {
        if($calendar = Calendar::find($id)) {

            if($calendar->appointments()->create($request->all()))
                return $this->sendSuccess('The Appointment has been created');

            return $this->sendFailure();
        }

        abort(404);
    }

    /**
     * Edit calendar appointment
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function edit(Request $request, $calendar_id, $appointment_id)
    {
        if($calendar = Calendar::find($id)) {

            if($appointment = $calendar->appointments()->where('appointments.id', $appointment_id)->first()) {

                return view('nina::admin.calendar.appointment.edit')
                            ->with('calendar', $calendar)
                            ->with('appointment', $appointment);
            }
        }

        abort(404);
    }

    /**
     * Update calendar appointment
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function update(AppointmentRequest $request, $calendar_id, $appointment_id)
    {
        if($calendar = Calendar::find($id)) {

            if($appointment = $calendar->appointments()->where('appointments.id', $appointment_id)->first()) {

                if($appointment->update($request->all()))
                    return $this->sendSuccess('The Appointment has been updated');

                return $this->sendFailure();
            }
        }

        abort(404);
    }

    /**
     * Delete calendar appointment
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function destroy(Request $request, $calendar_id, $appointment_id)
    {
        if($calendar = Calendar::find($id)) {

            if($appointment = $calendar->appointments()->where('appointments.id', $appointment_id)->first()) {

                $appointment->delete();
                
                return $this->sendSuccess('The Appointment has been deleted');
            }
        }

        abort(404);
    }
}
