<?php

namespace MrJohnMain\Nina\Helpers;

use Carbon\Carbon;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Date {

    /**
     * Make a readable date
     * @param \Carbon $date The date
     * @return string
     */
    public static function readable($date) {
        return self::readableDate($date);
    }
    
    /**
     * Make a readable date
     * @param \Carbon $date The date
     * @return string
     */
    public static function readableDate($date) {
        if(!$date) {
            return '';
        }

        if(is_string($date) || is_numeric($date)) {
            $date = Carbon::parse($date);
        }

        if(is_object($date)) {
            try {
                if(intval($date->format('Y')) < 1)
                    return '';

                return $date->format('d/m/Y');
            }
            catch(\Throwable $e) {
                return '';
            }
        }
    }
    
    /**
     * Make a readable date & time
     * @param \Carbon $date The date
     * @return string
     */
    public static function readableDateTime($date) {
        if(!$date) {
            return '';
        }

        if(is_string($date) || is_numeric($date)) {
            $date = Carbon::parse($date);
        }

        if(is_object($date)) {
            try {
                if(intval($date->format('Y')) < 1)
                    return '';

                return $date->format('d/m/Y H:i');
            }
            catch(\Throwable $e) {
                return '';
            }
        }
    }
    
    /**
     * Make a date/time string
     * @param \Carbon $date The date
     * @return string
     */
    public static function dateTimeString($date) {
        if(!$date || !is_object($date)) {
            return '';
        }

        try {
            return $date->toDateTimeString();
        }
        catch(\Throwable $e) {
            return '';
        }
    }
    
    /**
     * Format a date/time string
     * @param string $date The date
     * @param string $format Format
     * @return string
     */
    public static function format($date, $format) {
        if(!$date || !is_object($date)) {
            return '';
        }

        try {
            return $date->format($format);
        }
        catch(\Throwable $e) {
            return '';
        }
    }

    /**
     * Figure out the quarter from a data
     * @param \Carbon $date The date
     * @param integer $quarter_1 Month of quarter 1
     * @return \Carbon
     */
    public static function quarterForDate($start_at, $quarter_1) {
        $quarter_index = self::quarterIndexForDate($start_at, $quarter_1);
        $quarter_year = $start_at->month < $quarter_1 ? $start_at->year - 1 : $start_at->year;

        return 'Q' . $quarter_index . ' ' . $quarter_year;
    }

    /**
     * Figure out the start of a quarter
     * @param \Carbon $date The date
     * @param integer $quarter_1 Month of quarter 1
     * @return \Carbon
     */
    public static function startOfQuarter($start_at, $quarter_1) {
        $quarter_year = $start_at->month < $quarter_1 ? $start_at->year - 1 : $start_at->year;
        $quarter_index = self::quarterIndexForDate($start_at, $quarter_1);

        return self::quarterStartForYear($quarter_year, $quarter_1, $quarter_index);
    }

    /**
     * Figure out the end of a quarter
     * @param \Carbon $date The date
     * @param integer $quarter_1 Month of quarter 1
     * @return \Carbon
     */
    public static function endOfQuarter($start_at, $quarter_1) {
        $quarter_year = $start_at->month < $quarter_1 ? $start_at->year - 1 : $start_at->year;
        $quarter_index = self::quarterIndexForDate($start_at, $quarter_1);

        return self::quarterEndForYear($quarter_year, $quarter_1, $quarter_index);
    }

    /** Determine the fiscal quarter (1-4) containing a date. */
    private static function quarterIndexForDate($date, $quarter_1) {
        $month_offset = ($date->month - $quarter_1 + 12) % 12;

        return intdiv($month_offset, 3) + 1;
    }

    /**
     * Quarter one start date from year
     * @param integer $year Year
     * @param integer $quarter_1 Quarter 1 month index
     * @return \Carbon
     */
    public static function quarterOneStartForYear($year, $quarter_1) {
        return self::quarterStartForYear($year, $quarter_1);
    }

    /**
     * Quarter one end date from year
     * @param integer $year Year
     * @param integer $quarter_1 Quarter 1 month index
     * @return \Carbon
     */
    public static function quarterOneEndForYear($year, $quarter_1) {
        return self::quarterEndForYear($year, $quarter_1);
    }

    /**
     * Quarter two start date from year
     * @param integer $year Year
     * @param integer $quarter_1 Quarter 1 month index
     * @return \Carbon
     */
    public static function quarterTwoStartForYear($year, $quarter_1) {
        return self::quarterStartForYear($year, $quarter_1, 2);
    }

    /**
     * Quarter two end date from year
     * @param integer $year Year
     * @param integer $quarter_1 Quarter 1 month index
     * @return \Carbon
     */
    public static function quarterTwoEndForYear($year, $quarter_1) {
        return self::quarterEndForYear($year, $quarter_1, 2);
    }

    /**
     * Quarter three start date from year
     * @param integer $year Year
     * @param integer $quarter_1 Quarter 1 month index
     * @return \Carbon
     */
    public static function quarterThreeStartForYear($year, $quarter_1) {
        return self::quarterStartForYear($year, $quarter_1, 3);
    }

    /**
     * Quarter three end date from year
     * @param integer $year Year
     * @param integer $quarter_1 Quarter 1 month index
     * @return \Carbon
     */
    public static function quarterThreeEndForYear($year, $quarter_1) {
        return self::quarterEndForYear($year, $quarter_1, 3);
    }

    /**
     * Quarter four start date from year
     * @param integer $year Year
     * @param integer $quarter_1 Quarter 1 month index
     * @return \Carbon
     */
    public static function quarterFourStartForYear($year, $quarter_1) {
        return self::quarterStartForYear($year, $quarter_1, 4);
    }

    /**
     * Quarter four end date from year
     * @param integer $year Year
     * @param integer $quarter_1 Quarter 1 month index
     * @return \Carbon
     */
    public static function quarterFourEndForYear($year, $quarter_1) {
        return self::quarterEndForYear($year, $quarter_1, 4);
    }

    /**
     * Quarter two start date from year
     * @param integer $year Year
     * @param integer $quarter_1 Quarter 1 month index
     * @param integer [$quarter_index=1] Quarter index
     * @return \Carbon
     */
    public static function quarterStartForYear($year, $quarter_1, $quarter_index = 1) {
        $quarter_start = $quarter_1 + (($quarter_index - 1) * 3);

        if($quarter_start > 12) {
            $quarter_start -= 12;
            $year++;
        }

        return Carbon::createMidnightDate($year, $quarter_start, 1);
    }

    /**
     * Quarter two end date from year
     * @param integer $year Year
     * @param integer $quarter_1 Quarter 1 month index
     * @param integer [$quarter_index=1] Quarter index
     * @return \Carbon
     */
    public static function quarterEndForYear($year, $quarter_1, $quarter_index = 1) {
        return self::quarterStartForYear($year, $quarter_1, $quarter_index)->addMonth(2)->endOfMonth();
    }

    /**
     * Get list of months
     * @return array
     */
    public static function months() {
        return [1 => 'January', 2 => 'February', 3 => 'March', 4 => 'April', 5 => 'May', 6 => 'June', 7 => 'July', 8 => 'August', 9 => 'September', 10 => 'October', 11 => 'November', 12 => 'December'];
    }
}