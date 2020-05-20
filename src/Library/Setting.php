<?php

namespace MrJohnMain\Nina\Library;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Setting
{
    /**
     * Retrieve a setting
     * @param string $key The setting key
     * @return string|false
     */
    public static function get($key) {
        $setting = \MrJohnMain\Nina\Models\Setting::where('key', $key)->first();

        return $setting ? $setting->value : false;
    }
}
