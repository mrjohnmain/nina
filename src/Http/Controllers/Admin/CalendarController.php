<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

use MrJohnMain\Nina\Models\Calendar;
use MrJohnMain\Nina\Http\Requests\Calendar as CalendarRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CalendarController extends \MrJohnMain\Nina\Http\Controllers\Controller
{
    /**
     * Show the calendar dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        return view('nina::admin.calendar.index')
                    ->with('title', 'Calendars')
                    ->with('calendars', Calendar::orderBy('name', 'asc')->get());
    }

    /**
     * Show the calendar list.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function list()
    {
        return view('nina::admin.calendar.list')
                    ->with('calendars', Calendar::orderBy('name', 'asc')->get());
    }

    /**
     * Create a record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function create(Request $request)
    {
        return view('nina::admin.calendar.create')
                    ->with('title', 'Create New Calendar');
    }

    /**
     * Store a record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function store(CalendarRequest $request)
    {
        if($calendar = Calendar::create($request->all()))
            return $this->sendSuccess('The Calendar has been created');

        abort(404);
    }

    /**
     * Show the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function show(Request $request, $calendar_id)
    {
        if($calendar = Calendar::find($calendar_id)) {
            return view('nina::admin.calendar.show')
                        ->with('title', 'Editing ' . $calendar->name)
                        ->with('calendar', $calendar);
        }

        abort(404);
    }

    /**
     * Edit the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function edit(Request $request, $calendar_id)
    {
        if($calendar = Calendar::find($calendar_id)) {
            return view('nina::admin.calendar.edit')
                        ->with('title', 'Editing ' . $calendar->name)
                        ->with('calendar', $calendar);
        }

        abort(404);
    }

    /**
     * Update the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function update(CalendarRequest $request, $calendar_id)
    {
        if($calendar = Calendar::find($calendar_id)) {

            if($calendar->update($request->all()))
                return $this->sendSuccess('The Calendar has been updated');

            return $this->sendFailure();
        }

        abort(404);
    }

    /**
     * Delete the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function destroy(Request $request, $calendar_id)
    {
        if($calendar = Calendar::find($calendar_id)) {
            $calendar->delete();

            return $this->sendSuccess('The Calendar has been deleted');
        }

        abort(404);
    }
}
