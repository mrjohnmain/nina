<?php

namespace MrJohnMain\Nina\Models;

use Carbon\CarbonInterface;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Appointment extends Base
{
    use \MrJohnMain\Nina\Traits\Active;
    use \MrJohnMain\Nina\Traits\Ownable;
    use \MrJohnMain\Nina\Traits\Orderable;
    use \MrJohnMain\Nina\Traits\Contentable;
    use \Illuminate\Database\Eloquent\SoftDeletes;

    protected $casts = ['start_at' => 'datetime', 'end_at' => 'datetime', 'recur_weekly' => 'boolean', 'recur_monthly' => 'boolean', 'bookable' => 'boolean', 'capacity' => 'integer', 'created_at' => 'datetime', 'updated_at' => 'datetime'];

    protected static function booted() {
        // Bookings follow their times when an appointment moves, so nobody's places are lost or double-booked
        static::updated(function($appointment) {
            if($appointment->wasChanged('start_at') && $appointment->getOriginal('start_at') && $appointment->start_at) {
                $appointment->moveBookings($appointment->getOriginal('start_at'));
            }
        });

        // Deleting it cancels the bookings still to come, telling each person once
        static::deleted(fn($appointment) => $appointment->cancelBookings());
    }

    /*
     * Calendar relationship
     */
    public function calendar() {
        return $this->belongsTo(Calendar::class);
    }

    /*
     * Booking relationship
     */
    public function bookings() {
        return $this->hasMany(AppointmentBooking::class);
    }

    /*
     * Check if authorised
     * @return boolean
     */
    public function getAuthorisedAttribute() {
        return $this->calendar->authorised;
    }

    /**
     * Whether the person viewing may see it: anyone while it and its calendar are active,
     * and otherwise only whoever may change it
     * @return boolean
     */
    public function getVisibleAttribute() {
        return ($this->active && $this->calendar->active) || $this->authorised;
    }

    /**
     * How often it repeats: week, month, or null for once.
     * Weekly wins if both are set, as it already covers every month.
     * @return string|null
     */
    public function getRepeatsAttribute() {
        return $this->recur_weekly ? 'week' : ($this->recur_monthly ? 'month' : null);
    }

    /**
     * Scope to appointments which happen at least once in a range, counting repeats,
     * so that only those need expanding
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param CarbonInterface $from Start of the range, in the application's time zone
     * @param CarbonInterface $to End of the range, in the application's time zone
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeBetween($query, CarbonInterface $from, CarbonInterface $to) {
        $table = $this->getTable();

        return $query->where($table . '.start_at', '<', $to)
                     ->where(fn($query) => $query->where($table . '.recur_weekly', true)
                                                 ->orWhere($table . '.recur_monthly', true)
                                                 ->orWhere($table . '.end_at', '>', $from)
                                                 ->orWhere(fn($query) => $query->whereNull($table . '.end_at')->where($table . '.start_at', '>=', $from)));
    }

    /**
     * Each time it happens in a range, as start and end pairs. A monthly repeat on a day
     * a month lacks, such as the 31st, falls on that month's last day.
     * @param CarbonInterface $from Start of the range
     * @param CarbonInterface $to End of the range
     * @return \Illuminate\Support\Collection
     */
    public function occurrencesBetween(CarbonInterface $from, CarbonInterface $to) {
        if(!$this->start_at) {
            return collect();
        }

        $start = $this->start_at;
        $length = $this->end_at ? max(0, (int) $start->diffInSeconds($this->end_at)) : 0;
        $repeats = $this->repeats;

        // Jump straight to the repeat just before the range, rather than stepping through every earlier one
        $first = $repeats ? max(0, (int) floor($start->diffInUnit($repeats, $from->copy()->subSeconds($length))) - 1) : 0;

        $occurrences = collect();

        for($i = $first; ; $i++) {
            $begins = match($repeats) {
                'week' => $start->copy()->addWeeks($i),
                'month' => $start->copy()->addMonthsNoOverflow($i),
                default => $start->copy(),
            };

            if($begins >= $to) {
                break;
            }

            $ends = $this->end_at ? $begins->copy()->addSeconds($length) : null;

            if($ends ? $ends > $from : $begins >= $from) {
                $occurrences->push([$begins, $ends]);
            }

            if(!$repeats) {
                break;
            }
        }

        return $occurrences;
    }

    /**
     * The next times it happens that can still be booked
     * @param int [$most=null] How many, by default nina.widgets.booking-dates
     * @return \Illuminate\Support\Collection Start times
     */
    public function upcoming($most = null) {
        return $this->occurrencesBetween(now(), now()->addDays(config('nina.calendar.max-range-days', 400)))
                    ->map(fn($occurrence) => $occurrence[0])
                    ->filter(fn($start) => $start->isFuture())
                    ->take($most ?? config('nina.widgets.booking-dates', 8))
                    ->values();
    }

    /**
     * Places booked at each time, by its timestamp
     * @param \Illuminate\Support\Collection $times Start times
     * @return \Illuminate\Support\Collection
     */
    public function bookedAt($times) {
        $booked = $this->bookings()
                       ->whereIn('occurs_at', $times->map->toDateTimeString())
                       ->selectRaw('occurs_at, sum(places) as places')
                       ->groupBy('occurs_at')
                       ->pluck('places', 'occurs_at');

        return $times->mapWithKeys(fn($time) => [$time->getTimestamp() => (int) ($booked[$time->toDateTimeString()] ?? 0)]);
    }

    /**
     * Places left at one time, or null if there is no limit
     * @param \Carbon\CarbonInterface $time Start time
     * @return int|null
     */
    public function placesLeft($time) {
        return $this->capacity === null ? null : max(0, $this->capacity - $this->bookedAt(collect([$time]))->first());
    }

    /**
     * Move the bookings still to come to the same time of the new start, and tell each person
     * @param \Carbon\CarbonInterface $was Where it started before
     * @return void
     */
    public function moveBookings($was) {
        foreach($this->bookings()->where('occurs_at', '>=', now())->get() as $booking) {
            // Which repeat it was for, counted from the old start, kept at the same count from the new one
            $repeat = $this->repeats ? (int) round($was->diffInUnit($this->repeats, $booking->occurs_at)) : 0;

            $booking->update(['occurs_at' => match($this->repeats) {
                'week' => $this->start_at->copy()->addWeeks($repeat),
                'month' => $this->start_at->copy()->addMonthsNoOverflow($repeat),
                default => $this->start_at->copy(),
            }]);

            \Illuminate\Support\Facades\Notification::routes(['mail' => $booking->email])->notify(new \MrJohnMain\Nina\Notifications\Widget\BookingMoved($booking->setRelation('appointment', $this)));
        }
    }

    /**
     * Scope to appointments that have not finished, counting repeats as never finishing
     */
    public function scopeToCome($query) {
        $table = $this->getTable();

        return $query->where(fn($query) => $query->where($table . '.recur_weekly', true)
                                                 ->orWhere($table . '.recur_monthly', true)
                                                 ->orWhere($table . '.end_at', '>=', now())
                                                 ->orWhere(fn($query) => $query->whereNull($table . '.end_at')->where($table . '.start_at', '>=', now())));
    }

    /**
     * Cancel the bookings still to come, telling each person, and free their places. Those already past stay
     * as a record of who came.
     * @return void
     */
    public function cancelBookings() {
        foreach($this->bookings()->where('occurs_at', '>=', now())->get() as $booking) {
            \Illuminate\Support\Facades\Notification::routes(['mail' => $booking->email])->notify(new \MrJohnMain\Nina\Notifications\Widget\BookingCancelled($booking->setRelation('appointment', $this)));

            $booking->delete();
        }
    }
}
