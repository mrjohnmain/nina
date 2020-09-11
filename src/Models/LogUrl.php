<?php

namespace MrJohnMain\Nina\Models;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class LogUrl extends Base
{
    /*
     * User relationship
     */
    public function user() {
        return $this->belongsTo(User::class)->withTrashed();
    }

    /*
     * URL relationship
     */
    public function url() {
        return $this->belongsTo(Url::class)->withTrashed();
    }
}
