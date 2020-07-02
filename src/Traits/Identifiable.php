<?php

namespace MrJohnMain\Nina\Traits;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
trait Identifiable {

    /**
     * Get the PK or temp ID
     * @return integer|string
     */
    public function getIdentifierAttribute($value) {
        if(!$value) {
            $value = now()->format('YmdHis') . '-' . rand(0, 999);
            $this->identifier = $value;
        }

        return $value;
    }

    /**
     * Get by identifier
     * @param string $identifier Identifier
     * @return \MrJohnMain\Nina\Models\Base
     */
    public static function findByIdentifier($identifier) {
        return self::where('identifier', $identifier)->first();
    }
}
