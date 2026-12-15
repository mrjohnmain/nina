<?php

namespace MrJohnMain\Nina\Library;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

/**
 * Logs each time a widget is shown and used, with its action and page, in log_widgets. Nothing about who used it is
 * kept, so it needs no consent. Logging never stops a widget working.
 *
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class WidgetUsage {

    /** What the log's text columns hold, which is Laravel's default for a string */
    protected const LENGTH = 255;

    /** What a reference may hold, such as a calendar's reference, a list's name or dice notation */
    public const REFERENCE_PATTERN = '/^[A-Za-z0-9 _.:@+-]{0,100}$/';

    /** What each widget's script may report, as nothing else happens in the browser to count */
    public const SCRIPT_ACTIONS = [
        'dice' => ['roll'],
        'timer' => ['add'],
        'countdown' => ['add-up', 'add-duration', 'add-until'],
        'notes' => ['add'],
        'checklist' => ['add'],
    ];

    /**
     * Count one use
     * @param string $widget Widget type, such as dice
     * @param string $action Such as view, submit or roll
     * @param string|int|null [$reference=null] Which one, such as a calendar's reference
     * @param string|null [$path=null] The page, or the one this request is for
     * @return boolean Whether it was counted
     */
    public static function record($widget, $action, $reference = null, $path = null) {
        if(!self::counting() || !self::tableExists()) {
            return false;
        }

        $reference = is_scalar($reference) ? (string) $reference : '';

        try {
            \MrJohnMain\Nina\Models\LogWidget::create([
                'widget' => mb_substr(self::name($widget), 0, self::LENGTH),
                'action' => mb_substr((string) $action, 0, self::LENGTH),
                'reference' => $reference !== '' && preg_match(self::REFERENCE_PATTERN, $reference) ? $reference : null,
                'path' => mb_substr($path ?? self::page(), 0, self::LENGTH) ?: null,
            ]);

            return true;
        }
        catch(\Illuminate\Database\QueryException $e) {
            Log::warning('Widget usage could not be counted', ['widget' => $widget, 'action' => $action, 'error' => $e->getMessage()]);

            return false;
        }
    }

    /**
     * Whether an action is one a widget's script may report
     * @param string $widget Widget type
     * @param string $action Action
     * @return boolean
     */
    public static function reportable($widget, $action) {
        $actions = array_merge_recursive(self::SCRIPT_ACTIONS, config('nina.widgets.usage-actions', []));

        return in_array($action, $actions[self::name($widget)] ?? [], true);
    }

    /**
     * A widget's one name, from its class, however the type was written, such as dice for DICE or Dice_
     * @param string $widget Widget type
     * @return string
     */
    public static function name($widget) {
        $class = Widget::className($widget);

        // The class's own name, as PHP finds classes whatever their case
        return \Illuminate\Support\Str::kebab($class ? (new \ReflectionClass($class))->getShortName() : (string) $widget);
    }

    /**
     * The page a widget is on: this request's, or for one drawn into a page by a script, the page it came from
     * @return string|null
     */
    public static function page() {
        return request()->ajax() || !request()->isMethod('get') ? self::referringPage() : '/' . ltrim(request()->path(), '/');
    }

    /**
     * The path of the page a request came from, if it is on this site
     * @return string|null
     */
    public static function referringPage() {
        $referrer = parse_url((string) request()->headers->get('referer'));

        return ($referrer['host'] ?? null) === request()->getHost() ? ($referrer['path'] ?? '/') : null;
    }

    /**
     * Whether this request's uses should count: not when turned off, from the command line, in the admin area,
     * or for a page fetched ahead of time, which may never be seen
     * @return boolean
     */
    protected static function counting() {
        if(!config('nina.widgets.log-usage', true) || (app()->runningInConsole() && !app()->runningUnitTests())) {
            return false;
        }

        $request = request();
        $purpose = strtolower((string) ($request->headers->get('sec-purpose') ?? $request->headers->get('purpose')));

        return !$request->is('admin', 'admin/*') && !str_contains($purpose, 'prefetch') && !str_contains($purpose, 'prerender');
    }

    /**
     * Whether the table is there, asked once a request, so that a site that has not migrated logs it once rather than
     * for every widget, and nothing fails inside a transaction
     * @return boolean
     */
    protected static function tableExists() {
        $request = request();

        if(!$request->attributes->has('nina.log-widgets')) {
            $exists = Schema::hasTable('log_widgets');

            if(!$exists) {
                Log::warning('Widget usage is not counted, as the log_widgets table does not exist. Run php artisan migrate');
            }

            $request->attributes->set('nina.log-widgets', $exists);
        }

        return $request->attributes->get('nina.log-widgets');
    }
}
