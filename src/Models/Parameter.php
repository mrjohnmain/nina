<?php

namespace MrJohnMain\Nina\Models;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Parameter extends Base {

    /**
     * Parent relationship
     */
    public function parent() {
        return $this->morphTo();
    }

    /**
     * Get clean key
     * @return string
     */
    public function getCleanKeyAttribute() {
        return ucwords(preg_replace('/[^0-9a-zA-Z]/', ' ', $this->key));
    }

    /**
     * Set value
     * @param string $value Value
     * @return boolean
     */
    public function set($value) {
        return $this->update(['value' => $value]);
    }
}
