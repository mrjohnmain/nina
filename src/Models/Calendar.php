<?php

namespace MrJohnMain\Nina\Models;

use Carbon\CarbonInterface;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Calendar extends Base
{
    use \MrJohnMain\Nina\Traits\Parameterable;
    use \MrJohnMain\Nina\Traits\Active;
    use \MrJohnMain\Nina\Traits\Ownable;
    use \MrJohnMain\Nina\Traits\Orderable;
    use \MrJohnMain\Nina\Traits\Contentable;
    use \MrJohnMain\Nina\Traits\Referenceable;
    use \Illuminate\Database\Eloquent\SoftDeletes;

    protected $casts = ['google' => 'boolean', 'google_show_title' => 'boolean', 'active' => 'boolean'];

    protected static function booted() {
        // Its appointments go with it, so their bookings still to come are cancelled
        static::deleted(fn($calendar) => $calendar->appointments()->withTrashed()->get()->each->cancelBookings());
    }

    /*
     * Appointment relationship
     */
    public function appointments() {
        return $this->hasMany(Appointment::class)->ordered();
    }

    /*
     * Active appointment relationship
     */
    public function activeAppointments() {
        return $this->appointments()->active();
    }

    /*
     * Check if authorised
     * @return boolean
     */
    public function getAuthorisedAttribute() {
        return \Auth::check() && (\Auth::id() == $this->user_id || \Auth::user()->isAdmin());
    }

    /**
     * Find one the person viewing may see, by reference or ID: any active one, and
     * otherwise only one they may change
     * @param string|int $reference Reference or ID
     * @return self|null
     */
    public static function findVisible($reference) {
        $calendar = self::findByReference($reference);

        return $calendar && ($calendar->active || $calendar->authorised) ? $calendar : null;
    }

    /**
     * Find an active one by reference or ID, for embedding, which shows everyone the same thing
     * @param string|int $reference Reference or ID
     * @return self|null
     */
    public static function findActive($reference) {
        return self::active()->where(fn($query) => $query->where('reference', (string) $reference)->when(is_numeric($reference), fn($query) => $query->orWhere('id', $reference)))->first();
    }

    /**
     * The Google API key, falling back to the site's own
     * @return string|null
     */
    public function getGoogleApiKeyAttribute($value) {
        return $value ?: config('nina.calendar.google-api-key');
    }

    /**
     * Its active appointments between two times, with each repeat as its own event,
     * in the form FullCalendar reads
     * @param CarbonInterface $from Start of the range, in the application's time zone
     * @param CarbonInterface $to End of the range, in the application's time zone
     * @return \Illuminate\Support\Collection
     */
    public function eventsBetween(CarbonInterface $from, CarbonInterface $to) {
        return $this->activeAppointments()
                    ->between($from, $to)
                    ->get()
                    ->flatMap(fn($appointment) => $appointment->occurrencesBetween($from, $to)->map(fn($occurrence) => [$appointment, ...$occurrence]))
                    ->sortBy(fn($event) => $event[1]->getTimestamp())
                    ->map(fn($event) => array_filter([
                        'id' => $event[0]->id,
                        'groupId' => $event[0]->repeats ? 'appointment-' . $event[0]->id : null,
                        'title' => $event[0]->name,
                        'start' => $event[1]->toIso8601String(),
                        'end' => $event[2]?->toIso8601String(),
                        'url' => route('calendar.appointment.show', [$this->id, $event[0]->id]),
                    ], fn($value) => $value !== null))
                    ->values();
    }

    /**
     * What NINA's calendar script needs to draw it
     * @return array
     */
    public function embedOptions() {
        if($this->google) {
            return [
                'timeZone' => config('app.timezone'),
                'initialView' => 'dayGridMonth',
                'google' => [
                    'apiKey' => $this->google_api_key,
                    'calendarId' => $this->google_calendar_id,
                    'showTitle' => (bool) $this->google_show_title,
                ],
            ];
        }

        // In the site's zone, as appointments' own pages and bookings are, wherever the visitor is
        return [
            'timeZone' => config('app.timezone'),
            'initialView' => 'timeGridWeek',
            'events' => route('calendar.events', $this->reference ?: $this->id),
        ];
    }
}
