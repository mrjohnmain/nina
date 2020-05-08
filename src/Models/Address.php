<?php

namespace MrJohnMain\Nina\Models;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Address extends Base
{
    use \MrJohnMain\Nina\Traits\Active;

    /*
     * User relationship
     */
    public function user() {
        return $this->belongsTo(User::class);
    }

    /*
     * Order relationship
     */
    public function orders() {
        return $this->hasMany(Order::class);
    }

    /**
     * Scope a query to only include billing records.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeBilling($query)
    {
        return $query->where('billing', true);
    }

    /**
     * Scope a query to only include delivery records.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeDelivery($query)
    {
        return $query->where('delivery', true);
    }

    /*
     * Use billing address?
     * @return boolean
     */
    public function getUseBillingAttribute() {
        return !$this->exists;
    }
}
