<?php

namespace MrJohnMain\Nina\Library;

use Illuminate\Contracts\Cache\Repository;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Throwable;

/**
 * Emails unhandled exceptions to the site's administrator, without repeating itself
 *
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class ErrorEmail
{
    private const TRACE_LINES = 20;

    private const SUBJECT_LENGTH = 150;

    /** So that a failure while sending does not try to send */
    private static bool $sending = false;

    public static function send(Throwable $exception): void
    {
        $settings = config('nina.errors');

        if (self::$sending || ! $settings['email'] || ! $settings['to']) {
            return;
        }

        self::$sending = true;

        try {
            $cache = self::cache($settings['cache']);
            $key = 'nina:error:'.sha1(self::identity($exception));
            $window = $settings['repeat-minutes'] * 60;

            if (! $cache->add($key, true, $window)) {
                $cache->add($key.':repeats', 0, $window * 2);
                $cache->increment($key.':repeats');

                return;
            }

            $cache->add('nina:error:hour', 0, 3600);

            if ($cache->increment('nina:error:hour') > $settings['max-per-hour']) {
                // Not sent, so it is still due
                $cache->forget($key);

                return;
            }

            $subject = '['.config('app.name').' '.app()->environment().'] '.class_basename($exception).': '.self::message($exception);
            $body = self::body($exception, (int) $cache->pull($key.':repeats'));

            Mail::raw($body, fn ($mail) => $mail->to($settings['to'])->subject(Str::limit(Str::squish($subject), self::SUBJECT_LENGTH)));
        } catch (Throwable $failure) {
            // Logged rather than reported, which would come back here
            Log::warning('An error email could not be sent', ['error' => $failure->getMessage()]);
        } finally {
            self::$sending = false;
        }
    }

    private static function cache(?string $store): Repository
    {
        if ($store) {
            return Cache::store($store);
        }

        // Such as a web server, and a queue worker run from a shell
        $account = function_exists('posix_geteuid') ? posix_geteuid() : 0;

        return Cache::build(['driver' => 'file', 'path' => storage_path('framework/cache/nina-errors-'.$account)]);
    }

    /**
     * What makes two exceptions the same issue: numbers in messages and values in queries do not
     */
    private static function identity(Throwable $exception): string
    {
        $detail = $exception instanceof QueryException
            ? $exception->getCode().$exception->getSql()
            : preg_replace('/\d+/', '#', $exception->getMessage());

        return implode('|', [$exception::class, $exception->getFile(), $exception->getLine(), $detail]);
    }

    /**
     * Without the values bound to a query, which can be personal or secret
     */
    private static function message(Throwable $exception): string
    {
        return $exception instanceof QueryException
            ? preg_replace('/ \((Connection|SQL): .*$/s', '', $exception->getMessage())
            : $exception->getMessage();
    }

    private static function body(Throwable $exception, int $repeats): string
    {
        // The route's pattern rather than the address, which can hold a token
        $where = app()->runningInConsole()
            ? 'Command: '.($_SERVER['argv'][1] ?? 'unknown')
            : 'Request: '.request()->method().' '.config('app.url').'/'.ltrim(request()->route()?->uri() ?? request()->path(), '/');

        // No arguments, which can hold passwords
        $trace = collect($exception->getTrace())
            ->take(self::TRACE_LINES)
            ->map(fn ($frame) => ($frame['file'] ?? '[internal]').':'.($frame['line'] ?? 0).' '.($frame['class'] ?? '').($frame['type'] ?? '').$frame['function'].'()');

        return implode("\n", array_filter([
            $exception::class,
            self::message($exception),
            $exception instanceof QueryException ? 'Query: '.$exception->getSql() : null,
            '',
            'At: '.$exception->getFile().':'.$exception->getLine(),
            $where,
            'User: '.(rescue(fn () => auth()->id(), null, false) ?? 'none'),
            'Time: '.now()->toDateTimeString(),
            $repeats ? "Happened $repeats more times since it was last emailed" : null,
            '',
            ...$trace,
        ], fn ($line) => $line !== null));
    }
}
