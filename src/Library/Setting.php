<?php

namespace MrJohnMain\Nina\Library;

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
