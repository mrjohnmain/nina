<?php

namespace MrJohnMain\Nina\Helpers;

class User
{
    /*
     * Get administrator
     * @return \MrJohnMain\Nina\Models\User
     */
    public static function admin() {
        return \MrJohnMain\Nina\Models\User::where('level', '>', 1)->first();
    }
}
