<?php

namespace App;

class Order extends Base
{
    use Trt\Ownable;
    use \Illuminate\Database\Eloquent\SoftDeletes;

    /*
     * User relationsip
     */
    public function user() {
        return $this->belongsTo(User::class);
    }

    /*
     * Payment relationsip
     */
    public function payments() {
        return $this->hasMany(Payment::class);
    }

    /*
     * Item relationsip
     */
    public function items() {
        return $this->hasMany(OrderItem::class);
    }

    /*
     * Currency relationsip
     */
    public function currency() {
        return $this->belongsTo(Currency::class);
    }

    /*
     * Voucher relationsip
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
