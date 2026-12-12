<?php

namespace MrJohnMain\Nina\Library;

/**
 * The charts a site adds to NINA's admin pages, from admin.charts in its nina.json.
 *
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class AdminCharts
{
    public const PAGES = ['dashboard', 'sales'];

    public const TYPES = ['columns', 'bars', 'figure'];

    /**
     * Those for a page, with what they show
     * @param string $page One of PAGES
     * @param array [$arguments=[]] What the page knows, such as the report
     * @return \Illuminate\Support\Collection Each with a name, type and either marks or a figure. Both are null if its code failed
     */
    public static function on($page, array $arguments = []) {
        return collect(SiteFile::section('admin.charts'))
                    ->filter(fn($chart) => ($chart->on ?? 'dashboard') === $page && in_array($chart->type ?? 'bars', self::TYPES) && !empty($chart->source))
                    ->map(fn($chart, $key) => self::fill($chart, $key, $arguments))
                    ->values();
    }

    protected static function fill($chart, $key, $arguments) {
        $filled = ['name' => $chart->name ?? $key, 'type' => $chart->type ?? 'bars', 'prefix' => $chart->prefix ?? '', 'marks' => null, 'figure' => null];

        // A site's mistake must not take NINA's page with it
        try {
            $result = SiteFile::run($chart->source, $arguments);

            return $filled['type'] === 'figure'
                ? ['figure' => is_array($result) ? $result + ['shown' => ''] : ['shown' => (string) $result]] + $filled
                : ['marks' => collect($result)->map(fn($mark) => ['label' => (string) $mark['label'], 'value' => (float) $mark['value']] + $mark + ['shown' => number_format($mark['value'])])->values()] + $filled;
        }
        catch(\Throwable $exception) {
            report($exception);

            return $filled;
        }
    }

    /**
     * What is wrong with one
     * @param string $which How to name it
     * @param \stdClass $chart Chart
     * @return array Sentences
     */
    public static function problems($which, $chart) {
        return array_keys(array_filter([
            "$which has no name." => empty($chart->name),
            "$which is on a page that does not take charts. There are: " . implode(', ', self::PAGES) . '.' => !in_array($chart->on ?? 'dashboard', self::PAGES),
            "$which has a type that does not exist. There are: " . implode(', ', self::TYPES) . '.' => !in_array($chart->type ?? 'bars', self::TYPES),
            "$which gets its values from something that cannot be run: " . json_encode($chart->source ?? '') => !SiteFile::canRun($chart->source ?? null),
        ]));
    }
}
