<?php

namespace MrJohnMain\Nina\Traits;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
trait Referenceable {

    /**
     * Get by reference
     * @param string $reference Reference
     * @return \MrJohnMain\Nina\Models\Base
     */
    public static function findByReference($reference) {
        if($record = self::where('reference', $reference)->first())
            return $record;

        //Fallback to normal find
        if(is_numeric($reference))
            return self::find($reference);

        return null;
    }
}
