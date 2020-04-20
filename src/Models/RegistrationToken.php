<?php

namespace MrJohnMain\Nina\Models;

class RegistrationToken extends Base
{
    use \MrJohnMain\Nina\Traits\Ownable;

    protected $dates = ['expires_at', 'used_at'];

    /**
     * Scope a query to only include expired records.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeExpired($query)
    {
        return $query->where('expires_at', '<=', now());
    }

    /**
     * Scope a query to only include used records.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeUsed($query)
    {
        return $query->whereNotNull('used_at');
    }

    /**
     * Scope a query to only include available records.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeAvailable($query)
    {
        return $query->whereNotNull('used_at')->where('expires_at', '>', now());
    }
}
