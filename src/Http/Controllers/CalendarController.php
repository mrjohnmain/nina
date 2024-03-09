<?php

namespace MrJohnMain\Nina\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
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
        if(is_numeric($id))
            $calendar = Calendar::find($id);
        else
            $calendar = Calendar::findByReference($id);

        if($calendar) {

            if(!$calendar->active)
                abort(403);

            if($calendar->google) {
                $view = view()->exists('calendar.google.show') ? view('calendar.google.show') : view('nina::calendar.google.show');
            }
            else {
                $view = view()->exists('calendar.show') ? view('calendar.show') : view('nina::calendar.show');
            }

            return $view->with('title', $calendar->name)
                        ->with('calendar', $calendar);
        }

        abort(404);
    }
}
