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
        return self::where('reference', $reference)->first();
    }
}
