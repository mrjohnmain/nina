<?php

namespace MrJohnMain\Nina\Models;

/**
 * Belongs to a user, or to a guest's session through its token, until it has been ordered.
 *
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Basket extends Base
{
    use \MrJohnMain\Nina\Traits\Ownable;
    use \Illuminate\Database\Eloquent\SoftDeletes;

    protected $casts = ['ordered_at' => 'datetime'];

    protected $hidden = ['token'];

    /*
     * Item relationship
     */
    public function items() {
        return $this->hasMany(BasketItem::class);
    }

    /*
     * Order relationship, for one that has been started
     */
    public function order() {
        return $this->belongsTo(Order::class);
    }

    /*
     * Voucher relationship
     */
    public function voucher() {
        return $this->belongsTo(Voucher::class);
    }

    /**
     * Scope a query to only include those not ordered yet.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeOpen($query)
    {
        return $query->whereNull('ordered_at');
    }

    /**
     * What it comes to
     * @param string [$delivery_method=null] A key of nina.commerce.delivery
     * @return \MrJohnMain\Nina\Library\OrderTotals
     */
    public function totals($delivery_method = null) {
        // One that has sold out or been removed has no price, and stops the order in any case
        $items = $this->items->filter(fn($item) => $item->product);

        return app(\MrJohnMain\Nina\Library\OrderTotals::class, [
            'items' => $items,
            'voucher' => $this->voucher_problem ? null : $this->voucher,
            'delivery' => config('nina.commerce.delivery.' . $delivery_method),
        ]);
    }

    /**
     * Why its voucher cannot be used, if it has one that cannot
     * @return string|null
     */
    public function getVoucherProblemAttribute() {
        return $this->voucher_id && !$this->voucher?->usable ? 'That voucher can no longer be used.' : null;
    }
}
