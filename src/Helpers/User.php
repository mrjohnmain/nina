<?php

namespace MrJohnMain\Nina\Helpers;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class User
{
    /*
     * Get notifiable falling abck to any admin
     * @return \MrJohnMain\Nina\Models\User
     */
    public static function notifiable() {
        if($user = \MrJohnMain\Nina\Models\User::active()->where('notifications', true)->first()) {
            return $user;
        }

        return \MrJohnMain\Nina\Models\User::active()->where('level', '>', 1)->first();
    }

    /*
     * Get notifiables falling abck to any admin
     * @return \MrJohnMain\Nina\Models\User
     */
    public static function notifiables() {
        $users = \MrJohnMain\Nina\Models\User::active()->where('notifications', true)->get();

        if($users->isNotEmpty()) {
            return $users;
        }

        return \MrJohnMain\Nina\Models\User::active()->where('level', '>', 1)->get();
    }
}
