<?php

namespace MrJohnMain\Nina\Library;

use Carbon\CarbonImmutable;

/**
 * A length of time up to now, split into days, weeks or months, that can be compared with the one before.
 *
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
abstract class Report {

    public const DEFAULT_RANGE = '30-days';

    /** Each with its name, how many columns, and what each column is */
    public const RANGES = [
        '7-days' => ['Last 7 days', 7, 'day'],
        '30-days' => ['Last 30 days', 30, 'day'],
        '13-weeks' => ['Last 13 weeks', 13, 'week'],
        '12-months' => ['Last 12 months', 12, 'month'],
    ];

    protected const DATE_FORMATS = ['day' => 'j M', 'week' => 'j M', 'month' => 'M Y'];

    public string $range;

    /** @var \Carbon\CarbonImmutable */
    public $from;

    /** @var \Carbon\CarbonImmutable */
    public $to;

    protected int $columns;

    protected string $unit;

    /**
     * @param string [$range] One of RANGES
     */
    public function __construct($range = self::DEFAULT_RANGE) {
        $this->range = is_string($range) && isset(self::RANGES[$range]) ? $range : self::DEFAULT_RANGE;
        [, $this->columns, $this->unit] = self::RANGES[$this->range];
        $this->to = now()->toImmutable();
        $this->from = $this->to->startOf($this->unit)->sub($this->unit, $this->columns - 1);
    }

    protected function earlier($date) {
        return $this->unit === 'month' ? $date->subMonthsNoOverflow($this->columns) : $date->sub($this->unit, $this->columns);
    }

    /**
     * Put days into columns. They are grouped by day in the database, which every kind can do, and into weeks or months here
     * @param iterable $days Rows, each with a day and a value for each name
     * @param array $empty What a column with nothing has, by name
     * @param \Carbon\CarbonImmutable $from When the first column starts
     * @return \Illuminate\Support\Collection Each with a label and the values
     */
    protected function spread($days, array $empty, $from) {
        $columns = collect(range(0, $this->columns - 1))->mapWithKeys(function($index) use ($empty, $from) {
            $start = $from->add($this->unit, $index);

            return [$start->toDateString() => ['label' => ($this->unit === 'week' ? 'Week of ' : '') . $start->format(self::DATE_FORMATS[$this->unit])] + $empty];
        })->all();

        foreach($days as $day) {
            $column = CarbonImmutable::parse($day->day)->startOf($this->unit)->toDateString();

            foreach(array_keys($empty) as $name) {
                $columns[$column][$name] += $day->$name;
            }
        }

        return collect($columns)->values();
    }
}
