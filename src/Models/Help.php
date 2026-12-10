<?php

namespace MrJohnMain\Nina\Models;

use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use MrJohnMain\Nina\Observers\HelpObserver;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
#[ObservedBy([HelpObserver::class])]
class Help extends Base
{
    use \MrJohnMain\Nina\Traits\File;
    use \MrJohnMain\Nina\Traits\Ownable;
    use \MrJohnMain\Nina\Traits\Contentable;
    use \Illuminate\Database\Eloquent\SoftDeletes;

    protected $plain_text_content = true;

    /**
     * Define the table name
     *
     * @var string
     */
    protected $table = 'help';

    protected $casts = ['completed_at' => 'datetime', 'created_at' => 'datetime', 'updated_at' => 'datetime'];

    /*
     * Responder relationship
     */
    public function responder() {
        return $this->belongsTo(User::class);
    }

    /*
     * Comment relationship
     */
    public function comments() {
        return $this->hasMany(HelpComment::class)->orderBy('id', 'asc');
    }

    /**
     * Scope a query to only include open records.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeOpen($query)
    {
        return $query->whereNull('completed_at');
    }

    /**
     * Scope a query to only include closed records.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeClosed($query)
    {
        return $query->whereNotNull('completed_at');
    }

    /**
     * Scope a query to order by date
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('id', 'desc');
    }

    /*
     * Check if closed
     * @return boolean
     */
    public function getClosedAttribute() {
        return $this->completed_at ? true : false;
    }

    /*
     * Check if open
     * @return boolean
     */
    public function getOpenAttribute() {
        return !$this->closed;
    }

    /*
     * Status text
     * @return string
     */
    public function getStatusAttribute() {
        return $this->open ? 'Open' : 'Closed';
    }

    /*
     * Check if authorised
     * @return boolean
     */
    public function getAuthorisedAttribute() {
        return \Auth::check() && (\Auth::id() == $this->user_id || \Auth::user()->isAdmin());
    }

    /*
     * Close ticket
     */
    public function close() {
        $this->update(['completed_at' => now()]);

        if(\Auth::user()->isAdmin())
            $this->user->notify(new \MrJohnMain\Nina\Notifications\Help\Close($this));
    }

    /*
     * Reopen ticket
     */
    public function reopen() {
        $this->update(['completed_at' => null]);

        if(\Auth::user()->isAdmin())
            $this->user->notify(new \MrJohnMain\Nina\Notifications\Help\Reopen($this));
        else
            \MrJohnMain\Nina\Helpers\User::notifiable()?->notify(new \MrJohnMain\Nina\Notifications\Help\Admin\Reopen($this));

    }
}
