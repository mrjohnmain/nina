<?php

namespace MrJohnMain\Nina\Library;

class Information
{
    /*
     * Get text from reference
     * @param string $reference Reference
     * @return string
     */
    public static function textFromReference($reference) {
        if($text = \MrJohnMain\Nina\Models\Information::where('reference', $reference)->where('active', true)->first())
            return $text->content;

        return '';
    }
}
