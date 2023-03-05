<?php

namespace MrJohnMain\Nina\Library;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Media
{
    public static function __callStatic($name, $arguments) {

        if($reference = $arguments[0]) {

            if($media = \MrJohnMain\Nina\Models\Media::findByReference($reference)) {

                if(\Str::endsWith(strtolower($name), 'url')) {
                    $function = \Str::snake($name);
                    return $media->$name();
                }

                return Image::$name($media->image);
            }
        }
    }
}
