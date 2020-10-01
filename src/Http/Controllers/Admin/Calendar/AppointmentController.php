<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin\Calendar;

use MrJohnMain\Nina\Models\Calendar;
use MrJohnMain\Nina\Models\Appointment;
use MrJohnMain\Nina\Http\Requests\Calendar\Appointment as AppointmentRequest;
use Illuminate\Http\Request;

class AppointmentController extends \MrJohnMain\Nina\Http\Controllers\Controller
{
    /**
     * Show the appointment dashboard
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request, $calendar_id)
    {
        if($calendar = Calendar::find($calendar_id)) {
            return view('nina::admin.calendar.appointment.index')
                            ->with('title', $calendar->title)
                            ->with('calendar', $calendar);
        }

        abort(404);
    }

    /**
     * Show the appointment listing
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function list(Request $request, $calendar_id)
    {
        if($calendar = Calendar::find($calendar_id)) {

            if(!$calendar->authorised)
                abort(403);

            return view('nina::admin.calendar.appointment.list')
                        ->with('calendar', $calendar);
        }

        abort(404);
    }

    /**
     * Create a record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function create(Request $request, $calendar_id)
    {
        if($calendar = Calendar::find($calendar_id)) {

            if(!$calendar->authorised)
                abort(403);

            return view('nina::admin.calendar.appointment.edit')
                            ->with('title', 'Create Appointment')
                            ->with('calendar', $calendar)
                            ->with('appointment', new Appointment());
        }

        abort(404);
    }

    /**
     * Store a record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function store(AppointmentRequest $request, $calendar_id)
    {
        if($calendar = Calendar::find($calendar_id)) {

            if(!$calendar->authorised)
                abort(403);

            if($appointment = $calendar->appointments()->create($request->all())) {

                return $this->sendSuccess('The Appointment has been created');
            }
        }

        abort(404);
    }

    /**
     * Show the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function show(Request $request, $calendar_id, $appointment_id)
    {
        return redirect()->route('admin.calendar.appointment.edit', [$calendar_id, $appointment_id]);
    }

    /**
     * Edit the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function edit(Request $request, $calendar_id, $appointment_id)
    {
        if($calendar = Calendar::find($calendar_id)) {

            if(!$calendar->authorised)
                abort(403);

            if($appointment = $calendar->appointments()->where('appointments.id', $appointment_id)->first()) {

                return view('nina::admin.calendar.appointment.edit')
                                ->with('title', 'Editing ' . $calendar->title)
                                ->with('calendar', $calendar)
                                ->with('appointment', $appointment);
            }

        }

        abort(404);
    }

    /**
     * Update the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function update(AppointmentRequest $request, $calendar_id, $appointment_id)
    {
        if($calendar = Calendar::find($calendar_id)) {

            if(!$calendar->authorised)
                abort(403);

            if($appointment = $calendar->appointments()->where('appointments.id', $appointment_id)->first()) {

                if($appointment->update($request->all()))
                    return $this->sendSuccess('The Appointment has been updated');

                return $this->sendFailure();
            }

        }

        abort(404);
    }

    /**
     * Delete the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function destroy(Request $request, $calendar_id, $appointment_id)
    {
        if($calendar = Calendar::find($calendar_id)) {

            if(!$calendar->authorised)
                abort(403);

            if($appointment = $calendar->appointments()->where('appointments.id', $appointment_id)->first()) {

                $appointment->delete();

                return $this->sendSuccess('The appointment has been deleted');
            }

        }

        abort(404);
    }
}
