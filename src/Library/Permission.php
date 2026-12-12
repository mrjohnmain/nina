<?php

namespace MrJohnMain\Nina\Library;

use \MrJohnMain\Nina\Models\User;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Permission
{
    /*
     * Load the config file
     * @return \stdClass
     */
    public static function load()
    {
        return SiteFile::data();
    }

    /*
     * Find users with permission
     * @param string $key Permission Key
     * @return \Collection
     */
    public static function usersWithPermission($key) {

        return User::select('users.*')
                                ->join('permissions', 'users.id', '=', 'permissions.user_id')
                                ->where('permissions.key', $key)
                                ->where('permissions.granted', true)
                                ->where('users.active', true)
                                ->get();
    }
}
