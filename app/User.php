<?php

namespace App;

use Laravel\Cashier\Billable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Authenticatable
{
    use Billable, Notifiable, SoftDeletes;

    /**
     * The attributes that aren't mass assignable.
     *
     * @var array
     */
    protected $guarded = ['id'];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /*
     * Basket relationsip
     */
    public function basket() {
        return $this->hasOne(Basket::class);
    }

    /*
     * Order relationsip
     */
    public function orders() {
        return $this->hasMany(Order::class);
    }

    /*
     * Payment relationsip
     */
    public function payments() {
        return $this->hasMany(Payment::class);
    }

    /*
     * Help relationsip
     */
    public function help() {
        return $this->hasMany(Help::class)->orderBy('created_at', 'desc');
    }

    /*
     * Open help relationsip
     */
    public function helpOpen() {
        return $this->help()->open();
    }

    /*
     * Closed help relationsip
     */
    public function helpClosed() {
        return $this->help()->closed();
    }

    /*
     * Check if can add design
     * @return boolean
     */
    public function canAddDesign() {
        return $this->designs()->active()->count() < $this->max_designs;
    }
}
