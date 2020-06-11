<?php

namespace MrJohnMain\Nina\Models;

use Laravel\Cashier\Billable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class User extends Authenticatable
{
    use Billable, Notifiable, SoftDeletes;
    use \MrJohnMain\Nina\Traits\Active;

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
     * Address relationship
     */
    public function addresses() {
        return $this->hasMany(Address::class);
    }

    /*
     * Basket relationship
     */
    public function basket() {
        return $this->hasOne(Basket::class);
    }

    /*
     * Order relationship
     */
    public function orders() {
        return $this->hasMany(Order::class);
    }

    /*
     * Payment relationship
     */
    public function payments() {
        return $this->hasMany(Payment::class);
    }

    /*
     * Page relationship
     */
    public function pages() {
        return $this->hasMany(Page::class);
    }

    /*
     * Post relationship
     */
    public function posts() {
        return $this->hasMany(Post::class);
    }

    /*
     * Category relationship
     */
    public function categories() {
        return $this->belongsToMany(Category::class, 'user_categories');
    }

    /*
     * Help relationship
     */
    public function help() {
        return $this->hasMany(Help::class)->orderBy('created_at', 'desc');
    }

    /*
     * Open help relationship
     */
    public function helpOpen() {
        return $this->help()->open();
    }

    /*
     * Closed help relationship
     */
    public function helpClosed() {
        return $this->help()->closed();
    }

    /*
     * Check if has category
     * @param \MrJohnMain\Nina\Models\Category $category Category
     * @return boolean
     */
    public function hasCategory($category) {
        return $this->categories()->pluck('categories.id')->contains($category->id);
    }

    /*
     * Is standard
     * @return boolean
     */
    public function isStandard() {
        return $this->level == 0;
    }

    /*
     * Is admin
     * @return boolean
     */
    public function isAuthor() {
        return $this->level > 0;
    }

    /*
     * Is admin
     * @return boolean
     */
    public function isAdmin() {
        return $this->level > 1;
    }

    /*
     * Is super
     * @return boolean
     */
    public function isSuper() {
        return $this->level > 2;
    }

    /*
     * Text level
     * @return string
     */
    public function getTextLevelAttribute() {
        switch($this->level) {
            case 0:
                return 'Standard';
            case 1:
                return 'Author';
            case 2:
                return 'Admin';
            case 3:
                return 'Super';
        }
    }

    /*
     * Shipping address
     * @return Address
     */
    public function getAddressBillingAttribute() {
        if($address = $this->addresses()->billing()->first())
            return $address;

        return new Address;
    }

    /*
     * Delivery address
     * @return Address
     */
    public function getAddressDeliveryAttribute() {
        if($address = $this->addresses()->delivery()->first())
            return $address;

        return $this->address_billing;
    }

    /*
     * Get address of type
     * @param string [$type=billing] Type
     * @return Address
     */
    public function getAddress($type = 'billing') {
        if($type == 'billing') {

            if($address = $this->addresses()->billing()->first())
                return $address;

            return new Address(['user_id' => $this->id, 'billing' => true]);
        }

        if($address = $this->addresses()->delivery()->first())
            return $address;

        return new Address(['user_id' => $this->id, 'delivery' => true]);
    }

    /*
     * Save address
     * @param \Request $request Request
     * @return void
     */
    public function saveAddress($request) {
        $address_types = $request->use_address_billing ? ['billing'] : ['billing', 'delivery'];

        foreach($address_types as $address_type) {

            $address = $this->getAddress($address_type);

            $address->line_1 = $request->input('line_1.' . $address_type);
            $address->line_2 = $request->input('line_2.' . $address_type);
            $address->town = $request->input('town.' . $address_type);
            $address->county = $request->input('county.' . $address_type);
            $address->postcode = $request->input('postcode.' . $address_type);
            $address->telephone_home = $request->input('telephone_home.' . $address_type);
            $address->telephone_mobile = $request->input('telephone_mobile.' . $address_type);
            $address->save();
        }

        if($request->use_address_billing) {
            $this->addresses()->delivery()->delete();
        }
    }
}
