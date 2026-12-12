<?php

namespace MrJohnMain\Nina\Models;

use Illuminate\Database\Eloquent\Attributes\ObservedBy;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Payment extends Base
{
    use \MrJohnMain\Nina\Traits\Ownable;
    use \Illuminate\Database\Eloquent\SoftDeletes;

    protected $casts = ['charged_at' => 'datetime', 'refunded_at' => 'datetime'];

    /*
     * Order relationship
     */
    public function order() {
        return $this->belongsTo(Order::class);
    }

    /*
     * Currency relationship
     */
    public function currency() {
        return $this->belongsTo(Currency::class);
    }

    /**
     * Scope a query to only include charged records.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeCharged($query)
    {
        return $query->whereNotNull('charged_at');
    }

    /**
     * Scope a query to only include refunded records.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeRefunded($query)
    {
        return $query->whereNotNull('refunded_at');
    }

    /*
     * Charge
     * @return boolean
     */
    public function charge() {
        return !$this->charged_at && $this->update(['charged_at' => now()]);
    }

    /*
     * Refund
     * @return boolean
     */
    public function refund() {
        return $this->charged_at && !$this->refunded_at && $this->update(['refunded_at' => now()]);
    }
}
