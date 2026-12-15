<?php

namespace MrJohnMain\Nina\Models;

use Illuminate\Support\Str;

/**
 * Someone on a newsletter list, who counts once they have confirmed and until they leave
 *
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class NewsletterSubscriber extends Base
{
    protected $casts = ['confirmed_at' => 'datetime', 'unsubscribed_at' => 'datetime'];

    protected $hidden = ['token'];

    /**
     * Scope to those who have confirmed and not left
     */
    public function scopeSubscribed($query) {
        return $query->whereNotNull('confirmed_at')->whereNull('unsubscribed_at');
    }

    public function getIsSubscribedAttribute() {
        return $this->confirmed_at && !$this->unsubscribed_at;
    }

    /**
     * subscribed, pending or unsubscribed
     * @return string
     */
    public function getStatusAttribute() {
        return $this->unsubscribed_at ? 'unsubscribed' : ($this->confirmed_at ? 'subscribed' : 'pending');
    }

    /**
     * Where someone leaves, to put in every newsletter sent to them
     * @return string
     */
    public function getUnsubscribeUrlAttribute() {
        return route('newsletter.unsubscribe', $this->token);
    }

    /**
     * Start again for someone signing up. Someone still to confirm keeps their link, so that an earlier email
     * still works; someone who left gets a new one
     * @return self
     */
    public function restart() {
        $keep = $this->status === 'pending' && $this->token;

        $this->fill(['token' => $keep ? $this->token : Str::random(64), 'confirmed_at' => null, 'unsubscribed_at' => null]);
        $this->updated_at = now();
        $this->save();

        return $this;
    }
}
