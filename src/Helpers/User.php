<?php

namespace MrJohnMain\Nina\Helpers;

class User
{
    /*
     * Get administrator
     * @return \App\User
     */
    public static function admin() {
        return \App\User::where('admin', true)->first();
    }
}
