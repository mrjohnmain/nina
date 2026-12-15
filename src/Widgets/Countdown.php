<?php

namespace MrJohnMain\Nina\Widgets;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use MrJohnMain\Nina\Library\Component;
use MrJohnMain\Nina\Models\Base;
use MrJohnMain\Nina\Interfaces\Widget;
use MrJohnMain\Nina\Models\Calendar;

/**
 * A countdown to a time, or to the next event in a calendar: Widget::countdown('2027-06-01 09:00') or
 * Widget::countdown('calendar:events'). Given nothing, visitors make their own, kept in their browser:
 * Widget::countdown(), or Widget::countdown(null, ['list' => 'kitchen']) to keep a separate set
 *
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Countdown implements Widget {

    protected const CALENDAR = 'calendar:';

    protected $target;
    protected $list;
    protected $label;
    protected $url;

    public function __construct(?Base $model = null) {
    }

    /**
     * Nothing is sent to the server
     * @return false
     */
    public function process(Request $request) {
        return false;
    }

    public function render() {
        if($this->list) {
            return view('nina::widget.countdowns')
                        ->with('list', $this->list)
                        ->render();
        }

        return view('nina::widget.countdown')
                    ->with('target', $this->target)
                    ->with('label', $this->label)
                    ->with('url', $this->url)
                    ->render();
    }

    /**
     * @param string [$reference=null] A time in the site's time zone, calendar: and a calendar's reference, or nothing
     * @param array [$options=[]] list: which of the visitor's sets of countdowns, when given nothing
     * @return Widget|false
     */
    public static function load($reference = null, array $options = []) {
        $countdown = new self();
        $reference = trim((string) $reference);

        if($reference === '') {
            $countdown->list = \Illuminate\Support\Str::slug((string) ($options['list'] ?? '')) ?: 'default';

            return $countdown;
        }

        if(str_starts_with($reference, self::CALENDAR)) {
            $event = self::nextEvent(substr($reference, strlen(self::CALENDAR)));

            if($event) {
                [$countdown->target, $countdown->label, $countdown->url] = [Carbon::parse($event['start']), $event['title'], $event['url']];

                return $countdown;
            }
        }
        elseif($reference !== '') {
            try {
                $countdown->target = Carbon::parse($reference, config('app.timezone'));

                return $countdown;
            }
            catch(\Carbon\Exceptions\InvalidFormatException $e) {
                // Logged below
            }
        }

        Log::warning('Countdown widget has nothing to count down to', ['countdown' => $reference]);

        return false;
    }

    /**
     * A calendar's next event that has not started, looking as far ahead as one request for events may
     * @param string $reference Calendar reference or ID
     * @return array|null
     */
    protected static function nextEvent($reference) {
        if(!Component::enabled('calendar')) {
            return null;
        }

        $calendar = Calendar::findActive($reference);

        return $calendar?->eventsBetween(now(), now()->addDays(config('nina.calendar.max-range-days', 400)))
                        ->first(fn($event) => Carbon::parse($event['start'])->isFuture());
    }
}
