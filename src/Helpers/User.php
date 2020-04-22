<?php

namespace MrJohnMain\Nina\Helpers;

class User
{
    /*
     * Get administrator
     * @return \MrJohnMain\Nina\Models\User
     */
    public static function admin() {
        return \MrJohnMain\Nina\Models\User::where('admin', true)->first();
    }
}
