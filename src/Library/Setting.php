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
        $settings = once(fn() => \MrJohnMain\Nina\Models\Setting::pluck('value', 'key'));

        return $settings->get($key, false);
    }
}
