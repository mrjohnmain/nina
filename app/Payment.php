<?php

namespace App;

class Payment extends Base
{
    use \Illuminate\Database\Eloquent\SoftDeletes;

    /*
     * User relationsip
     */
    public function user() {
        return $this->belongsTo(User::class);
    }

    /*
     * Order relationsip
     */
    public function order() {
        return $this->belongsTo(Order::class);
    }

    /*
     * Currency relationsip
     */
    public function currency() {
        return $this->belongsTo(Currency::class);
    }
}
