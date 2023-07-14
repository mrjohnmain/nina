<?php

namespace MrJohnMain\Nina\Models;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Setting extends Base {

    use \MrJohnMain\Nina\Traits\Super;

    /*
     * Check if text input
     * @return boolean
     */
    public function getTextAttribute() {
        return $this->type == 'text';
    }

    /*
     * Check if textarea input
     * @return boolean
     */
    public function getTextareaAttribute() {
        return $this->type == 'textarea';
    }

    /*
     * Check if checkbox input
     * @return boolean
     */
    public function getCheckboxAttribute() {
        return $this->type == 'checkbox';
    }

    /**
     * Retrieve a setting
     * @param string $key The setting key
     * @return string|false
     */
    public static function get($key) {
        $setting = self::where('key', $key)->first();

        return $setting ? $setting->value : false;
    }
}
