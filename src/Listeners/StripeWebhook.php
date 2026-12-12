<?php

namespace MrJohnMain\Nina\Listeners;

use Laravel\Cashier\Events\WebhookReceived;
use MrJohnMain\Nina\Library\Checkout;
use MrJohnMain\Nina\Library\StripePayments;
use MrJohnMain\Nina\Models\Payment;

/**
 * Acts on what Stripe says about orders. Cashier has already checked its signature.
 *
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class StripeWebhook
{
    public const EVENTS = [
        'checkout.session.completed',
        'checkout.session.async_payment_succeeded',
        'checkout.session.async_payment_failed',
        'checkout.session.expired',
        'charge.refunded',
    ];

    public function __construct(protected Checkout $checkout, protected StripePayments $stripe) {
    }

    public function handle(WebhookReceived $event) {
        // Cashier checks no signature if it has no secret, and then anyone could say they had paid
        if(!in_array($event->payload['type'], self::EVENTS) || !$this->stripe->available()) {
            return;
        }

        // The session can lack optional fields, such as payment_intent for a free order
        $object = (object) ($event->payload['data']['object'] + ['payment_status' => null, 'status' => null, 'payment_intent' => null]);

        if($event->payload['type'] === 'charge.refunded') {
            $this->refunded($object);

            return;
        }

        // Sessions for subscriptions, and from anything else using the account, are not ours
        if(!$payment = Payment::where('provider', StripePayments::PROVIDER)->where('provider_session', $object->id)->first()) {
            return;
        }

        $event->payload['type'] === 'checkout.session.async_payment_failed'
            ? $this->checkout->fail($payment)
            : $this->checkout->apply($payment, $object);
    }

    /** Covers refunds made in Stripe's dashboard, as well as confirming our own */
    protected function refunded($charge) {
        $payment = $charge->payment_intent ? Payment::where('provider', StripePayments::PROVIDER)->where('provider_reference', $charge->payment_intent)->first() : null;

        if($payment) {
            $this->checkout->recordRefund($payment, $charge->amount_refunded);
        }
    }
}
