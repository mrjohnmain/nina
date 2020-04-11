<?php

namespace App;

class Address extends Base
{
    /*
     * User relationsip
     */
    public function user() {
        return $this->belongsTo(User::class);
    }

    /*
     * Order relationsip
     */
    public function orders() {
        return $this->hasMany(Order::class);
    }
}
