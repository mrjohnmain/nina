<?php

namespace MrJohnMain\Nina\Library;

use Illuminate\Support\Facades\Route;

/**
 * A site's nina.json, which is how it adds to the admin area. nina:doctor reports what is wrong with it.
 *
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class SiteFile
{
    public const LEVELS = ['author' => 1, 'admin' => 2, 'super' => 3, 'mega' => 4];

    protected const SECTIONS = ['parameters', 'permissions', 'permission_groups', 'admin'];

    protected static $read = [];

    /**
     * Everything in it, or null if it is not there or is not valid
     * @return \stdClass|null
     */
    public static function data() {
        $path = base_path('nina.json');

        if(!is_file($path)) {
            return null;
        }

        $contents = file_get_contents($path);

        // Compared by what it says, as two changes in one second can leave its date and size the same
        if(!array_key_exists($contents, self::$read)) {
            $data = json_decode($contents);
            self::$read = [$contents => is_object($data) ? $data : null];
        }

        return self::$read[$contents];
    }

    /**
     * One part of it
     * @param string $name Where it is, such as admin.pages
     * @return array What is there, by name, or empty
     */
    public static function section($name) {
        $section = data_get(self::data(), $name);

        return is_object($section) ? array_filter((array) $section, 'is_object') : [];
    }

    /**
     * Run something it names
     * @param string $source A class with __invoke, Class::method or Class@method
     * @param array [$arguments=[]] Values by the name of the argument that wants them
     * @return mixed
     */
    public static function run($source, array $arguments = []) {
        return app()->call(class_exists($source) ? $source . '@__invoke' : $source, $arguments);
    }

    /**
     * Check that something it names is there to run
     * @param mixed $source As for run()
     * @return boolean
     */
    public static function canRun($source) {
        if(!is_string($source)) {
            return false;
        }

        [$class, $method] = array_pad(preg_split('/::|@/', $source, 2), 2, '__invoke');

        return class_exists($class) && method_exists($class, $method);
    }

    /**
     * What is wrong with it
     * @return array Sentences
     */
    public static function problems() {
        if(!is_file(base_path('nina.json'))) {
            return [];
        }

        if(!$data = self::data()) {
            return ['nina.json is not valid JSON, so all of it is being ignored.'];
        }

        $problems = array_map(fn($key) => "nina.json has \"$key\", which means nothing. There are: " . implode(', ', self::SECTIONS) . '.', array_diff(array_keys((array) $data), self::SECTIONS));

        foreach((array) ($data->parameters ?? []) as $type => $parameters) {
            $problems = array_merge($problems, Parameter::problems($type, (array) $parameters));
        }

        foreach(self::section('admin.pages') as $key => $page) {
            $problems = array_merge($problems, self::pageProblems("The page \"$key\" in nina.json", $page));
        }

        foreach(self::section('admin.charts') as $key => $chart) {
            $problems = array_merge($problems, AdminCharts::problems("The chart \"$key\" in nina.json", $chart));
        }

        return array_values($problems);
    }

    protected static function pageProblems($which, $page) {
        return array_keys(array_filter([
            "$which has no name." => empty($page->name),
            "$which needs either a view or a route." => empty($page->view) === empty($page->route),
            "$which uses a view that does not exist: " . ($page->view ?? '') => !empty($page->view) && !view()->exists($page->view),
            "$which uses a route that does not exist: " . ($page->route ?? '') => !empty($page->route) && !Route::has($page->route),
            "$which gets its data from something that cannot be run: " . json_encode($page->data ?? '') => isset($page->data) && !self::canRun($page->data),
            "$which has a level that does not exist. There are: " . implode(', ', array_keys(self::LEVELS)) . '.' => isset($page->level) && !isset(self::LEVELS[$page->level]),
        ]));
    }
}
