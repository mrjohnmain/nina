<?php

namespace MrJohnMain\Nina\Library;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Information
{
    /*
     * Get text from reference
     * @param string $reference Reference
     * @param string [$default=''] Default
     * @return string
     */
    public static function get($reference, $default = '') {
        if($text = \MrJohnMain\Nina\Models\Information::where('reference', $reference)->where('active', true)->first())
            return $text->content ?: $default;

        return $default;
    }
}
