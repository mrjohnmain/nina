<?php

namespace MrJohnMain\Nina\Library;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Throwable;

/**
 * What /health reports. A site adds anything else it depends on, with Health::check().
 *
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Health {

    /**
     * @var array
     */
    protected static $checks = [];

    /**
     * Add a check, which passes unless it throws
     * @param string $name Name
     * @param callable $check Check
     * @param integer|null [$cache_seconds=null] How long to remember the answer, for slow checks
     * @return void
     */
    public static function check($name, callable $check, $cache_seconds = null) {
        self::$checks[$name] = [$check, $cache_seconds];
    }

    /**
     * Remove every added check
     * @return void
     */
    public static function flush() {
        self::$checks = [];
    }

    /**
     * Run every check
     * @return array Each name, with whether it passed
     */
    public static function results() {
        $results = ['database' => self::passes(fn() => DB::connection()->getPdo())];

        foreach(self::$checks as $name => [$check, $seconds]) {
            $results[$name] = $seconds ? Cache::remember('nina.health.' . $name, $seconds, fn() => self::passes($check)) : self::passes($check);
        }

        return $results;
    }

    protected static function passes(callable $check) {
        try {
            $check();

            return true;
        }
        catch(Throwable $exception) {
            report($exception);

            return false;
        }
    }
}
