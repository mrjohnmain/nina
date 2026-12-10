<?php

namespace MrJohnMain\Nina\Library;

/**
 * Subscriptions through Stripe, all kept here so nothing else needs to know about Cashier.
 *
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Billing {

    public const SUBSCRIPTION = 'default';

    /**
     * Whether Stripe has been set up, as paid plans are not offered until it is. Without
     * the webhook secret, Cashier accepts forged webhooks that could grant a paid plan
     * @return boolean
     */
    public function available() {
        return filled(config('cashier.secret')) && filled(config('cashier.webhook.secret')) && filled($this->price());
    }

    /**
     * Start paying on a page hosted by Stripe
     * @param \MrJohnMain\Nina\Models\User $user User
     * @return string Address to send them to
     */
    public function checkoutUrl($user) {
        return $user->newSubscription(self::SUBSCRIPTION, $this->price())
                    ->checkout([
                        'success_url' => route('account') . '?subscribed=1',
                        'cancel_url' => route('pricing'),
                    ])->url;
    }

    /**
     * Manage a subscription on a page hosted by Stripe
     * @param \MrJohnMain\Nina\Models\User $user User
     * @return string Address to send them to
     */
    public function portalUrl($user) {
        return $user->billingPortalUrl(route('account'));
    }

    /**
     * Stop charging someone straight away, for closing their account
     * @param \MrJohnMain\Nina\Models\User $user User
     * @return void
     */
    public function cancelNow($user) {
        foreach($user->subscriptions as $subscription) {
            if(!$subscription->ended()) {
                $subscription->cancelNow();
            }
        }
    }

    protected function price() {
        return config('nina.plans.' . config('nina.billing.paid-plan') . '.stripe_price');
    }
}
