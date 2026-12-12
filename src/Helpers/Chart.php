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
