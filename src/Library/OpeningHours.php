<?php

namespace MrJohnMain\Nina\Library;

/**
 * Opening hours written as one line for each row, such as "Tuesday to Saturday: 11am to 3pm", read into
 * a week that a script can tell "open now" from. Lines it cannot read still show in the table, and are
 * left out of the week. A later line for the same day replaces an earlier one.
 *
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class OpeningHours {

    public const MINUTES_IN_A_DAY = 1440;

    protected const DAYS = [
        'monday' => 0, 'mon' => 0,
        'tuesday' => 1, 'tues' => 1, 'tue' => 1,
        'wednesday' => 2, 'weds' => 2, 'wed' => 2,
        'thursday' => 3, 'thurs' => 3, 'thur' => 3, 'thu' => 3,
        'friday' => 4, 'fri' => 4,
        'saturday' => 5, 'sat' => 5,
        'sunday' => 6, 'sun' => 6,
    ];

    protected const GROUPS = [
        'weekdays' => [0, 1, 2, 3, 4], 'weekday' => [0, 1, 2, 3, 4],
        'weekends' => [5, 6], 'weekend' => [5, 6],
        'daily' => [0, 1, 2, 3, 4, 5, 6], 'everyday' => [0, 1, 2, 3, 4, 5, 6], 'every day' => [0, 1, 2, 3, 4, 5, 6], 'all week' => [0, 1, 2, 3, 4, 5, 6],
    ];

    protected const ALL_DAY = ['24 hours', 'open 24 hours', 'all day', '24/7'];

    /**
     * Each non-blank line, as [days, hours], or [line] where it has no colon
     * @param string $text Text
     * @return array
     */
    public static function lines($text) {
        return array_values(array_map(
            fn($line) => str_contains($line, ':') ? array_map('trim', explode(':', $line, 2)) : [$line],
            array_filter(array_map('trim', preg_split('/\R/', (string) $text)))
        ));
    }

    /**
     * The week, Monday first, each day a list of [opens, closes] in minutes after its midnight. Closing after
     * midnight is past 1440.
     * @param string $text Text
     * @return array|null Null if no line could be read
     */
    public static function week($text) {
        $week = array_fill(0, 7, []);
        $understood = false;

        foreach(self::lines($text) as $line) {
            $days = count($line) === 2 ? self::days($line[0]) : null;
            $hours = $days ? self::hours($line[1]) : null;

            if($hours !== null) {
                foreach($days as $day) {
                    $week[$day] = $hours;
                }

                $understood = true;
            }
        }

        return $understood ? $week : null;
    }

    /**
     * Days, Monday as 0, from such as "Tuesday to Saturday", "Mon, Wed & Fri" or "Weekends"
     * @param string $text Text
     * @return array|null Null if any part is not a day
     */
    public static function days($text) {
        $text = self::dashesToTo(strtolower($text));
        $days = [];

        foreach(preg_split('/\s*(?:,|&|\band\b)\s*/', $text, -1, PREG_SPLIT_NO_EMPTY) as $part) {
            if(isset(self::GROUPS[trim($part)])) {
                $days = array_merge($days, self::GROUPS[trim($part)]);
                continue;
            }

            $ends = array_map(fn($day) => self::day($day), explode(' to ', $part));

            if(in_array(null, $ends, true) || count($ends) > 2) {
                return null;
            }

            // A range can wrap round the week, such as Friday to Monday
            for($day = $ends[0]; ; $day = ($day + 1) % 7) {
                $days[] = $day;

                if($day === end($ends)) {
                    break;
                }
            }
        }

        return $days ? array_values(array_unique($days)) : null;
    }

    /**
     * Opening times from such as "9am to 5pm", "9:30-17:00", "11 to 3pm, 6 to 10pm" or "Closed"
     * @param string $text Text
     * @return array|null Null if it cannot be read
     */
    public static function hours($text) {
        $text = trim(strtolower($text));

        if(str_starts_with($text, 'closed')) {
            return [];
        }

        if(in_array($text, self::ALL_DAY, true)) {
            return [[0, self::MINUTES_IN_A_DAY]];
        }

        $ranges = [];

        foreach(preg_split('/\s*(?:,|&|\band\b)\s*/', self::dashesToTo($text), -1, PREG_SPLIT_NO_EMPTY) as $part) {
            $range = self::range($part);

            if(!$range) {
                return null;
            }

            $ranges[] = $range;
        }

        return $ranges ?: null;
    }

    /**
     * One range, such as "9 to 5", in minutes
     * @return array|null
     */
    protected static function range($text) {
        $ends = explode(' to ', $text);

        if(count($ends) !== 2) {
            return null;
        }

        [$from, $to] = array_map(fn($time) => self::time($time), $ends);

        if(!$from || !$to) {
            return null;
        }

        // A suffix on one side only, as in "9 to 5pm", usually belongs to both, unless that would open after closing
        $to[2] ??= $from[2] !== null && self::minutes([...$to, $from[2]]) > self::minutes($from) ? $from[2] : null;

        if($from[2] === null && $to[2] !== null) {
            $from[2] = self::minutes([...array_slice($from, 0, 2), $to[2]]) <= self::minutes($to) ? $to[2] : ($to[2] === 'pm' ? 'am' : 'pm');
        }

        $opens = self::minutes($from);
        $closes = self::minutes($to);

        // A close without am or pm, as in "9 to 5", means the afternoon if that is after opening, otherwise the next morning
        if($to[2] === null && $closes <= $opens && $to[0] < 12 && $closes + 12 * 60 > $opens) {
            $closes += 12 * 60;
        }

        if($closes === 0) {
            $closes = self::MINUTES_IN_A_DAY;
        }

        return [$opens, $closes > $opens ? $closes : $closes + self::MINUTES_IN_A_DAY];
    }

    /**
     * A time, as [hour, minute, am, pm or null]
     * @return array|null
     */
    protected static function time($text) {
        $text = str_replace('.m.', 'm', trim($text));

        if(in_array($text, ['noon', 'midday'], true)) {
            return [12, 0, 'pm'];
        }

        if($text === 'midnight') {
            return [12, 0, 'am'];
        }

        if(!preg_match('/^(\d{1,2})(?:[:.](\d{2}))?\s*(am|pm|a|p)?$/', $text, $parts)) {
            return null;
        }

        $hour = (int) $parts[1];
        $minute = (int) ($parts[2] ?? 0);
        $suffix = isset($parts[3]) && $parts[3] !== '' ? $parts[3][0] . 'm' : null;

        if($minute > 59 || $hour > ($suffix ? 12 : 24) || ($suffix && $hour === 0)) {
            return null;
        }

        return [$hour, $minute, $suffix];
    }

    protected static function minutes(array $time) {
        [$hour, $minute, $suffix] = $time;

        if($suffix) {
            $hour = $hour % 12 + ($suffix === 'pm' ? 12 : 0);
        }

        return $hour * 60 + $minute;
    }

    protected static function day($text) {
        $word = preg_replace('/[^a-z]/', '', $text);

        return self::DAYS[$word] ?? self::DAYS[rtrim($word, 's')] ?? null;
    }

    protected static function dashesToTo($text) {
        return preg_replace('/\s*(?:-|–|—|\bto\b|\btill\b|\buntil\b|\bthrough\b|\bthru\b)\s*/u', ' to ', $text);
    }
}
