<?php

namespace MrJohnMain\Nina\Models;

use MrJohnMain\Nina\Localisation\Currency;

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
        return $this->belongsTo(\MrJohnMain\Nina\Models\Currency::class)->withTrashed();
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

    /**
     * Scope a query to only include those someone could be paying on Stripe's page.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeAwaitingStripe($query)
    {
        return $query->where('provider', \MrJohnMain\Nina\Library\StripePayments::PROVIDER)->whereNotNull('provider_session')->whereNull('charged_at');
    }

    /**
     * How it is getting on
     * @return string
     */
    public function getStatusAttribute() {
        return match(true) {
            (bool) $this->refunded_at => 'Refunded',
            $this->refunded > 0 => 'Partly refunded',
            (bool) $this->charged_at => 'Paid',
            (bool) $this->order?->cancelled_at => 'Not taken',
            default => 'Awaiting payment',
        };
    }

    /*
     * Record that this was paid some other way. Stripe says for itself when it has been paid
     * @return boolean
     */
    public function charge() {
        return !$this->provider && !$this->charged_at && $this->update(['charged_at' => now()]);
    }

    /**
     * A cost in the smallest unit of this payment's currency
     * @param float|string $cost Cost
     * @return integer
     */
    public function minor($cost) {
        return Currency::toMinor($cost, $this->currency);
    }

    /**
     * Record how much has been returned in total. This never goes down, as Stripe's webhooks can arrive out of order
     * @param integer $minor Amount in the payment's currency's smallest unit
     * @return integer How much of it is new
     */
    public function recordRefund($minor) {
        $before = $this->minor($this->refunded);
        $refunded = max($minor, $before);

        $this->update([
            'refunded' => Currency::fromMinor($refunded, $this->currency),
            'refunded_at' => $this->refunded_at ?: ($refunded >= $this->minor($this->cost) ? now() : null),
        ]);

        return $refunded - $before;
    }
}
