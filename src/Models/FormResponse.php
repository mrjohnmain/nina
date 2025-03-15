<?php

namespace MrJohnMain\Nina\Models;

use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use MrJohnMain\Nina\Observers\FormResponseObserver;
use MrJohnMain\Nina\Observers\IpObserver;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
#[ObservedBy([FormResponseObserver::class])]
#[ObservedBy([IpObserver::class])]
class FormResponse extends Base
{
    use \Illuminate\Database\Eloquent\SoftDeletes;

    protected $casts = ['blacklist' => 'boolean', 'sent_at' => 'datetime', 'released_at' => 'datetime', 'resent_at' => 'datetime', 'created_at' => 'datetime', 'updated_at' => 'datetime'];

    /*
     * Form relationship
     */
    public function form() {
        return $this->belongsTo(Form::class);
    }

    /*
     * Response value relationship
     */
    public function responseValues() {
        return $this->hasMany(FormResponseValue::class);
    }

    /*
     * Recipient user relationship
     */
    public function recipients() {
        return $this->belongsToMany(User::class, 'form_response_recipients');
    }

    /**
     * Scope a query to only include blacklisted records.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeBlacklisted($query)
    {
        return $query->where('blacklist', true);
    }

    /**
     * Scope a query to only include valid records.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeValid($query)
    {
        return $query->where('blacklist', false);
    }

    /*
     * Value for field
     * @param \MrJohnMain\Nina\Models\FormField $field Field
     * @return string
     */
    public function valueFor($field) {
        if($response_value = $this->responseValues()->where('form_response_values.form_field_id', $field->id)->first()) {
            return $response_value->value;
        }

        return '';
    }

    /*
     * Check if should blacklist
     * @return boolean
     */
    public function checkBlacklist() {

        if($blacklist_match = $this->form->shouldBlacklist($this)) {
            $this->update(['blacklist' => true, 'blacklist_match' => $blacklist_match]);
            return true;
        }

        return false;
    }

    /*
     * Release from blacklist
     * @return boolean
     */
    public function release() {
        $this->update(['blacklist' => false, 'released_at' => now()]);
        $this->send();
    }

    /*
     * Resend
     * @return boolean
     */
    public function resend() {
        $this->update(['resent_at' => now()]);
        $this->send();
    }

    /*
     * Blacklist or send
     * @return boolean
     */
    public function blacklistOrSend() {
        if(!$this->checkBlacklist()) {
            $this->send();
        }
    }

    /*
     * Blacklist or send
     * @return boolean
     */
    protected function send() {

        $notifiables = \MrJohnMain\Nina\Helpers\User::notifiables();

        if($notifiables->isEmpty()) {
            return false;
        }

        foreach($notifiables as $notifiable) {

            $notifiable->notify(new \MrJohnMain\Nina\Notifications\Widget\Form($this));

        }

        $this->update(['sent_at' => now()]);
        $this->recipients()->sync($notifiables->pluck('id'));

        return true;
    }
}
