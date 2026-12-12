<?php

namespace MrJohnMain\Nina\Library;

use Illuminate\Support\Facades\Route;

/**
 * The pages a site adds to the admin area, from admin.pages in its nina.json.
 *
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class AdminPages
{
    protected const DEFAULT_SECTION = 'This Site';

    /**
     * Those someone can use, for the menu
     * @param \MrJohnMain\Nina\Models\User $user User
     * @return \Illuminate\Support\Collection Pages, by the area they go in
     */
    public static function menu($user) {
        return collect(SiteFile::section('admin.pages'))
                    ->filter(fn($page) => !empty($page->name) && (!empty($page->view) || (!empty($page->route) && Route::has($page->route))) && self::allows($page, $user))
                    ->map(fn($page, $key) => [
                        'section' => $page->section ?? self::DEFAULT_SECTION,
                        'name' => $page->name,
                        'icon' => $page->icon ?? null,
                        'url' => !empty($page->view) ? route('admin.site.show', $key) : route($page->route),
                        'count' => 0,
                        'vue' => false,
                        'active' => !empty($page->view)
                            ? request()->routeIs('admin.site.show') && request()->route()->parameter('key') === $key
                            : request()->routeIs(preg_replace('/\.[^.]+$/', '.*', $page->route)),
                    ])
                    ->groupBy('section');
    }

    /**
     * One that has a view for NINA to show
     * @param string $key Its name in nina.json
     * @return \stdClass|null
     */
    public static function find($key) {
        $page = SiteFile::section('admin.pages')[$key] ?? null;

        return empty($page->view) ? null : $page;
    }

    /**
     * Check if someone can use one
     * @param \stdClass $page Page
     * @param \MrJohnMain\Nina\Models\User $user User
     * @return boolean
     */
    public static function allows($page, $user) {
        // A level that was mistyped must not let in more people than was meant
        $level = SiteFile::LEVELS[$page->level ?? 'admin'] ?? SiteFile::LEVELS['mega'];

        return $user->level >= $level && (empty($page->permission) || $user->hasPermission($page->permission));
    }
}
