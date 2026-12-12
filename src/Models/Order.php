<?php

namespace MrJohnMain\Nina\Models;

use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use MrJohnMain\Nina\Observers\OrderObserver;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
#[ObservedBy([OrderObserver::class])]
class Order extends Base
{
    use \MrJohnMain\Nina\Traits\Parameterable;
    use \MrJohnMain\Nina\Traits\Ownable;
    use \Illuminate\Notifications\Notifiable;
    use \Illuminate\Database\Eloquent\SoftDeletes;

    /** The addresses are copies, as the originals can be changed, and go when an account closes */
    protected $casts = [
        'ordered_at' => 'datetime',
        'shipped_at' => 'datetime',
        'charged_at' => 'datetime',
        'cancelled_at' => 'datetime',
        'billing_address' => 'array',
        'delivery_address' => 'array',
        'stock_held' => 'boolean',
    ];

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
        return $this->belongsTo(Currency::class)->withTrashed();
    }

    /*
     * Voucher relationship
     */
    public function voucher() {
        return $this->belongsTo(Voucher::class)->withTrashed();
    }

    /*
     * Address relationship, for the user's address as it is now
     */
    public function address() {
        return $this->belongsTo(Address::class);
    }

    /**
     * Scope a query to only include records that need to be sent. An order someone is
     * still paying for, or gave up on, is not one of them.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeNew($query)
    {
        return $query->whereNotNull('charged_at')->whereNull('shipped_at')->whereNull('cancelled_at');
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

    /**
     * Scope a query to only include those the customer finished, rather than gave up on.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeComplete($query)
    {
        return $query->whereNotNull('ordered_at');
    }

    /**
     * How it is getting on
     * @return string
     */
    public function getStatusAttribute() {
        return match(true) {
            (bool) $this->cancelled_at => 'Cancelled',
            $this->cost > 0 && $this->refunded >= $this->cost => 'Refunded',
            (bool) $this->shipped_at => 'Shipped',
            (bool) $this->charged_at => 'Paid',
            (bool) $this->ordered_at => 'Processing payment',
            default => 'Awaiting payment',
        };
    }

    /**
     * How much has been returned
     * @return float
     */
    public function getRefundedAttribute() {
        return (float) $this->payments->sum('refunded');
    }

    /**
     * Its page, with a signature that lets in someone with no account
     * @return string
     */
    public function getUrlAttribute() {
        return \URL::signedRoute('order.show', $this->reference);
    }

    /**
     * A cost in this order's currency
     * @param float|string $cost Cost
     * @return string
     */
    public function display($cost) {
        return \MrJohnMain\Nina\Localisation\Currency::display($cost, $this->currency);
    }

    /**
     * What the site's nina.json adds to orders that its customer should see
     * @return array Values by name
     */
    public function customerParameters() {
        return \MrJohnMain\Nina\Library\Parameter::shown($this, fn($parameter) => !empty($parameter->checkout) || !empty($parameter->customer));
    }

    /**
     * The lines of one of its addresses that have anything on them, with the country's name
     * @param array $address Address
     * @return array
     */
    public function addressLines(array $address) {
        $country = $address['country'] ?? null;

        return array_filter(array_merge($address, ['country' => \MrJohnMain\Nina\Library\Checkout::countries()[$country] ?? $country]));
    }

    /**
     * Something a person typed, for an email's Markdown, where it could otherwise become a link
     * @param string $text Text
     * @return \Illuminate\Support\HtmlString
     */
    public function plain($text) {
        // Entities are left alone by Markdown, and turned back for an email's plain text
        return new \Illuminate\Support\HtmlString(preg_replace_callback('/[^\p{L}\p{N}\s]/u', fn($match) => '&#' . mb_ord($match[0]) . ';', preg_replace('/\s+/', ' ', (string) $text)));
    }

    /**
     * Where its emails go, as it may have no user
     * @return string
     */
    public function routeNotificationForMail() {
        return $this->email ?: $this->user?->email;
    }
}
