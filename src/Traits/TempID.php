<?php

namespace MrJohnMain\Nina\Traits;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
trait TempID {

    protected $temp_id;

    /**
     * Get the PK or temp ID
     * @return integer|string
     */
    public function getIdAttribute($value) {
        if($value)
            return $value;

        if(!$this->temp_id)
            $this->temp_id = $this->type . '-' . now()->format('YmdHis') . '-' . rand(0, 999);

        return $this->temp_id;
    }
}
