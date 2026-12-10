<?php

namespace MrJohnMain\Nina\Helpers;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class User
{
    /**
     * The user model this site is configured to use
     * @return string
     */
    public static function model() {
        return config('auth.providers.users.model', \MrJohnMain\Nina\Models\User::class);
    }

    /**
     * A new instance of the user model this site is configured to use
     * @return \MrJohnMain\Nina\Models\User
     */
    public static function newModel() {
        return app(self::model());
    }

    /*
     * Get notifiable falling abck to any admin
     * @return \MrJohnMain\Nina\Models\User
     */
    public static function notifiable() {
        if($user = self::model()::active()->where('notifications', true)->first()) {
            return $user;
        }

        return self::model()::active()->where('level', '>', 1)->first();
    }

    /*
     * Get notifiables falling abck to any admin
     * @return \MrJohnMain\Nina\Models\User
     */
    public static function notifiables() {
        $users = self::model()::active()->where('notifications', true)->get();

        if($users->isNotEmpty()) {
            return $users;
        }

        return self::model()::active()->where('level', '>', 1)->get();
    }
}
