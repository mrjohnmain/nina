<?php

namespace MrJohnMain\Nina\Library;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Parameter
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

            if(!is_file($config_file)) {
                return null;
            }


            self::$config = json_decode(file_get_contents($config_file));
        }

        return self::$config;
    }

    public static function forParent($parent) {

        $config = self::load();

        if(!empty($config->parameters) && !empty($config->parameters->{$parent->type})) {

            return collect($config->parameters->{$parent->type})->mapWithKeys(function($parameter, $key) use ($parent) {

                if(!empty($parameter->input_source)) {
                    $parameter->options = call_user_func($parameter->input_source, $parent);
                }
                else {
                    $parameter->options = [];
                }

                $parameter->value = $parent ? $parent->getParameterValue($key) : '';

                return [$key => $parameter];
            });
        }

        return collect([]);
    }

}
