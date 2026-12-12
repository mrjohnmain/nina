<?php

namespace MrJohnMain\Nina\Helpers;

/**
 * Sums for the admin area's charts.
 *
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Chart
{
    private const LARGEST_SHOWN_IN_FULL = 10000;

    /**
     * A round number to end an axis at, whose half is also round
     * @param float $largest The largest value on the chart
     * @return integer
     */
    public static function ceiling($largest) {
        $size = 10 ** max(0, (int) floor(log10(max($largest, 1))));

        foreach([2, 4, 6, 8, 10] as $multiple) {
            if($largest <= $multiple * $size) {
                return $multiple * $size;
            }
        }
    }

    /**
     * How much of an axis a value takes up
     * @param float $value Value
     * @param float $ceiling The end of the axis
     * @return float A percentage
     */
    public static function share($value, $ceiling) {
        return $ceiling > 0 ? round(100 * max(0, $value) / $ceiling, 2) : 0;
    }

    /**
     * A number short enough for an axis
     * @param float $value Value
     * @return string
     */
    public static function compact($value) {
        return match(true) {
            $value >= 1000000 => round($value / 1000000, 1) . 'M',
            $value >= self::LARGEST_SHOWN_IN_FULL => round($value / 1000, 1) . 'K',
            default => number_format($value),
        };
    }

    /**
     * How a figure has changed, as a percentage, such as up 12%
     * @param float|null $now Figure
     * @param float|null $before What it was
     * @return array|null Its direction, as up, down or level, and the words. Null if there is nothing to compare
     */
    public static function change($now, $before) {
        if(!$before || $now === null) {
            return null;
        }

        $change = (int) round(100 * ($now - $before) / $before);

        return match(true) {
            $change > 0 => ['up', 'Up ' . $change . '%'],
            $change < 0 => ['down', 'Down ' . abs($change) . '%'],
            default => ['level', 'No change'],
        };
    }
}
