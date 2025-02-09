<?php

namespace MrJohnMain\Nina\Models;

use MrJohnMain\Nina\Observers\OrderObserver;
use Stancl\Tenancy\Database\Concerns\BelongsToTenant;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
#[ObservedBy([OrderObserver::class])]
class Order extends Base
{
    use BelongsToTenant;
    use \MrJohnMain\Nina\Traits\Ownable;
    use \Illuminate\Database\Eloquent\SoftDeletes;

    protected $casts = ['shipped_at' => 'datetime', 'charged_at' => 'datetime', 'cancelled_at' => 'datetime'];

    /*
     * Payment relationship
     */
    public function payments() {
        return $this->hasMany(Payment::class);
    }

    /*
     * Item relationship
     */
    public function items() {
        return $this->hasMany(OrderItem::class);
    }

    /*
     * Currency relationship
     */
    public function currency() {
        return $this->belongsTo(Currency::class);
    }

    /*
     * Voucher relationship
     */
    public function voucher() {
        return $this->belongsTo(Voucher::class);
    }

    /**
     * Scope a query to only include new records.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeNew($query)
    {
        return $query->whereNull('shipped_at')->whereNull('charged_at')->whereNull('cancelled_at');
    }

    /**
     * Scope a query to order by date
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('id', 'asc');
    }

    /**
     * Scope a query to only include shipped records.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeShipped($query)
    {
        return $query->whereNotNull('shipped_at');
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
     * Scope a query to only include cancelled records.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeCancelled($query)
    {
        return $query->whereNotNull('cancelled_at');
    }

    /*
     * Ship
     * @return boolean
     */
    public function ship() {
        $this->update(['shipped_at' => now()]);
    }

    /*
     * Charge
     * @return boolean
     */
    public function charge() {
        $this->update(['charged_at' => now()]);
    }

    /*
     * Cancel
     * @return boolean
     */
    public function cancel() {
        $this->update(['cancelled_at' => now()]);
    }
}
