<?php

namespace MrJohnMain\Nina\Models;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class RegistrationToken extends Base
{
    use \MrJohnMain\Nina\Traits\Ownable;
    use \Illuminate\Notifications\Notifiable;

    protected $dates = ['sent_at', 'expires_at', 'used_at'];

    /**
     * Scope a query to only include expired records.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeExpired($query)
    {
        return $query->where('expires_at', '<=', now());
    }

    /**
     * Scope a query to only include used records.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeUsed($query)
    {
        return $query->whereNotNull('used_at');
    }

    /**
     * Scope a query to only include unused records.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeUnused($query)
    {
        return $query->whereNull('used_at');
    }

    /**
     * Scope a query to only include available records.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeAvailable($query)
    {
        return $query->unused()->where('expires_at', '>', now());
    }

    /*
     * Category relationship
     */
    public function categories() {
        return $this->belongsToMany(Category::class, 'registration_token_categories');
    }

    /*
     * Check if used
     * @return boolean
     */
    public function getUsedAttribute() {
        return $this->used_at ? true : false;
    }

    /*
     * Check if expired
     * @return boolean
     */
    public function getExpiredAttribute() {
        return !$this->used && $this->expires_at->lt(now());
    }

    /*
     * Resend the token
     * @param \Carbon [$expires_at=null] Expires at
     * @return boolean
     */
    public function resend($expires_at = null) {
        return $this->send($expires_at);
    }

    /**
     * Send the token
     * @param \Carbon [$expires_at=null] Expires at
     * @return boolean
     */
    public function send($expires_at = null) {
        if(!$expires_at)
            $expires_at = now()->addDay(config('nina.registration-token.expiry-days'));

        $this->update(['sent_at' => now(), 'expires_at' => $expires_at, 'sender_id' => \Auth::id()]);
        return $this->notify(new \MrJohnMain\Nina\Notifications\Registration\Send());
    }

    /*
     * Set used
     * @param \MrJohnMain\Nina\Models\User $user User
     * @return boolean
     */
    public function setUsed($user) {
        $this->update(['user_id' => $user->id, 'used_at' => now()]);

        $this->notify(new \MrJohnMain\Nina\Notifications\Registration\Complete());
        with(\MrJohnMain\Nina\Helpers\User::admin())->notify(new \MrJohnMain\Nina\Notifications\Registration\Accepted($this));
    }

    /**
     * Get by code
     * @param string $code Code
     * @return \MrJohnMain\Nina\Models\RegistrationToken
     */
    public static function getByCode($code) {
        return self::where('code', $code)->first();
    }
}
