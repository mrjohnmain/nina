<?php

namespace MrJohnMain\Nina\Models;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Permission extends Base {

    /**
     * User relationship
     */
    public function user() {
        return $this->belongsTo(User::class);
    }
}
