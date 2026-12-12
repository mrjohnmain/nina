<?php

namespace MrJohnMain\Nina\Library;

/**
 * What surrounds every admin page, for resources/assets/js/panel/Shell.vue to draw. Pages that are still
 * Blade views have the same one.
 *
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class AdminShell
{
    /**
     * @param \MrJohnMain\Nina\Models\User $user User
     * @return array
     */
    public static function props($user) {
        return [
            'site' => config('nina.short-name', config('app.name')),
            'user' => ['name' => $user->name, 'level' => $user->text_level],
            'areas' => AdminMenu::areas($user)->map(fn($area, $name) => ['name' => $name] + $area)->values(),
            'urls' => [
                'home' => route('home'),
                'dashboard' => route('admin.index'),
                'search' => route('admin.search.index'),
                'logout' => route('logout'),
                'profile' => route('admin.profile.edit'),
            ],
        ];
    }

    /**
     * What a page is for, from resources/lang/en/admin.php
     * @return string|null HTML
     */
    public static function description() {
        $key = 'nina::' . request()->route()?->getName();

        return \Illuminate\Support\Facades\Lang::has($key) && is_string(__($key)) ? __($key) : null;
    }

    /**
     * Whether a route's page is a Vue one, which others can move to without loading everything again
     * @param string $route Name
     * @return boolean
     */
    public static function isVue($route) {
        $controller = \Illuminate\Support\Facades\Route::getRoutes()->getByName($route)?->getControllerClass();

        return $controller && is_a($controller, \MrJohnMain\Nina\Interfaces\VuePage::class, true);
    }
}
