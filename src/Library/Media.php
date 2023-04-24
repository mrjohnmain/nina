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

                if(\Str::endsWith(strtolower($name), 'embed')) {
                    $function = str_replace('embed', 'url', \Str::snake($name));

                    $attributes = isset($arguments[1]) ? $arguments[1] : [];

                    return \Html::image($media->image->$function, $media->content, $attributes);
                }

                if(\Str::endsWith(strtolower($name), 'url')) {
                    $function = \Str::snake($name);
                    return $media->image->$function;
                }

                return Image::$name($media->image);
            }
        }
    }
}
