<?php

namespace MrJohnMain\Nina\Models;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class PostTag extends Base
{
    /*
     * Post relationship
     */
    public function post() {
        return $this->belongsTo(Post::class);
    }
}
