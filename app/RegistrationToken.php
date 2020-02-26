<?php

namespace App;

use Illuminate\Notifications\Notifiable;

class RegistrationToken extends Base
{
    use Notifiable;

    protected $dates = ['used_at', 'created_at', 'updated_at'];

    /*
     * User relationsip
     */
    public function user() {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope a query to only include pending records.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopePending($query)
    {
        return $query->whereNull('used_at');
    }
}
