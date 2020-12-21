<?php

namespace MrJohnMain\Nina\Library;

use \MrJohnMain\Nina\Models\User;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Permission
{
    protected static $config = null;

    /*
     * Load the config file
     * @return \stdClass
     */
    public static function load()
    {
        if (!self::$config) {

            $config_file = base_path() . DIRECTORY_SEPARATOR . 'nina.json';

            if(!is_file($config_file))
                return null;

            self::$config = json_decode(file_get_contents($config_file));
        }

        return self::$config;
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
