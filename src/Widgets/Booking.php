<?php

namespace MrJohnMain\Nina\Widgets;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use MrJohnMain\Nina\Library\Component;
use MrJohnMain\Nina\Models\Base;
use MrJohnMain\Nina\Interfaces\Widget;
use MrJohnMain\Nina\Models\Appointment;

/**
 * Booking places at an appointment that takes bookings, by the appointment's ID: Widget::booking(12).
 * A repeating appointment offers its next few times.
 *
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Booking implements Widget {

    protected $appointment;

    public function __construct(?Base $appointment = null) {
        $this->appointment = $appointment;
    }

    /**
     * Book places, as long as there are enough left
     * @param Request $request Request
     * @return string
     */
    public function process(Request $request) {
        $times = $this->appointment->upcoming();

        // A filled-in honeypot looks as though it worked, and books nothing
        if($request->hny) {
            Log::info('Booking widget honeypot triggered', ['appointment_id' => $this->appointment->id]);

            return __('nina::booking.received');
        }

        $input = $request->validate([
            'occurs_at' => ['required', 'string', function($attribute, $value, $fail) use ($times) {
                if(!$this->timeFrom($value, $times)) {
                    $fail(__('nina::booking.gone'));
                }
            }],
            // Square and angle brackets would make links in the emails, which come from the site
            'name' => ['required', 'string', 'max:255', 'not_regex:/[\[\]<>]/'],
            'email' => 'required|email|max:255',
            'places' => 'nullable|integer|min:1|max:' . $this->most(),
        ] + (\MrJohnMain\Nina\Library\Widget::captcha() ? ['g-recaptcha-response' => 'required|captcha'] : []), ['name.not_regex' => __('nina::booking.plain-name')]);

        $input['email'] = Str::lower($input['email']);

        $time = $this->timeFrom($input['occurs_at'], $times);
        $places = (int) ($input['places'] ?? 1);

        // Locking the appointment makes bookings at the same moment wait their turn, so it cannot be overbooked
        $booking = DB::transaction(function() use ($input, $time, $places) {
            $appointment = Appointment::whereKey($this->appointment->id)->lockForUpdate()->first();

            if($appointment->bookings()->where('occurs_at', $time)->where('email', $input['email'])->exists()) {
                throw ValidationException::withMessages(['email' => __('nina::booking.already')]);
            }

            $left = $appointment->placesLeft($time);

            if($left !== null && $places > $left) {
                throw ValidationException::withMessages(['places' => trans_choice('nina::booking.not-enough', $left)]);
            }

            return $appointment->bookings()->create(['occurs_at' => $time, 'name' => $input['name'], 'email' => $input['email'], 'places' => $places]);
        });

        Notification::routes(['mail' => $booking->email])->notify(new \MrJohnMain\Nina\Notifications\Widget\BookingConfirmation($booking));

        foreach(\MrJohnMain\Nina\Helpers\User::notifiables() as $notifiable) {
            $notifiable->notify(new \MrJohnMain\Nina\Notifications\Widget\Booking($booking));
        }

        Log::info('Booking widget booking stored', ['appointment_id' => $this->appointment->id, 'booking_id' => $booking->id]);

        return __('nina::booking.booked', [
            'name' => $booking->name,
            'places' => $places . ' ' . trans_choice('nina::booking.place', $places),
            'appointment' => $this->appointment->name,
            'time' => $time->format('l j F Y, H:i'),
            'are' => trans_choice('nina::booking.are', $places),
        ]);
    }

    public function render() {
        $times = $this->appointment->upcoming();

        return view('nina::widget.booking')
                    ->with('appointment', $this->appointment)
                    ->with('times', $times)
                    ->with('booked', $this->appointment->bookedAt($times))
                    ->with('most', $this->most())
                    ->with('captcha', \MrJohnMain\Nina\Library\Widget::captcha())
                    ->render();
    }

    /**
     * @param int $reference Appointment ID
     * @return Widget|false
     */
    public static function load($reference) {
        $appointment = Component::enabled('calendar') && is_numeric($reference)
            ? Appointment::active()->where('bookable', true)->whereHas('calendar', fn($calendar) => $calendar->active())->find($reference)
            : null;

        if($appointment) {
            return new self($appointment);
        }

        Log::warning('Booking widget appointment not found or not taking bookings', ['appointment' => $reference]);

        return false;
    }

    /**
     * One of the times on offer, matched exactly, so that no other time can be booked
     * @return \Carbon\Carbon|null
     */
    protected function timeFrom($value, $times) {
        try {
            $asked = Carbon::parse($value)->getTimestamp();
        }
        catch(\Carbon\Exceptions\InvalidFormatException $e) {
            return null;
        }

        return $times->first(fn($time) => $time->getTimestamp() === $asked);
    }

    /** The most places one booking can take */
    protected function most() {
        return max(1, min((int) config('nina.widgets.booking-places', 10), $this->appointment->capacity ?? PHP_INT_MAX));
    }
}
