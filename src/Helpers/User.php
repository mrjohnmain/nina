<?php

namespace MrJohnMain\Nina\Helpers;

class User
{
    /*
     * Get administrator
     * @return \MrJohnMain\Nina\Models\User
     */
    public static function admin() {
        if($user = \MrJohnMain\Nina\Models\User::active()->where('notifications', true)->first())
            return $user;

        return \MrJohnMain\Nina\Models\User::active()->where('level', '>', 1)->first();
    }

    /*
     * Get administrators
     * @return \MrJohnMain\Nina\Models\User
     */
    public static function admins() {
        $users = \MrJohnMain\Nina\Models\User::active()->where('notifications', true)->get();

        if($users->isNotEmpty())
            return $users;

        return \MrJohnMain\Nina\Models\User::active()->where('level', '>', 1)->get();
    }
}
