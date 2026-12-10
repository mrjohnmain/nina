<?php

namespace MrJohnMain\Nina\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Laravel\Cashier\Billable;
use MrJohnMain\Nina\Observers\UserObserver;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
#[ObservedBy([UserObserver::class])]
class User extends Authenticatable
{
    use Billable, Notifiable, SoftDeletes;
    use \MrJohnMain\Nina\Traits\Active;
    use \MrJohnMain\Nina\Traits\Categorisable;
    use \MrJohnMain\Nina\Traits\Parameterable;
    use \MrJohnMain\Nina\Traits\HasPlan;

    /**
     * The attributes that aren't mass assignable.
     *
     * @var array
     */
    protected $guarded = ['id'];

    /**
     * Anyone on a site that has them confirm their email address must do so again if it changes
     */
    protected static function booted()
    {
        static::updating(function($user) {
            if($user instanceof MustVerifyEmail && $user->isDirty('email')) {
                $user->email_verified_at = null;
            }
        });

        static::updated(function($user) {
            if($user instanceof MustVerifyEmail && $user->wasChanged('email')) {
                $user->sendEmailVerificationNotification();
            }
        });
    }

    /**
     * The same for a site's own user class, so that what a site's code and the admin
     * area each store against a user can be found by the other
     * @return string
     */
    public function getMorphClass()
    {
        return self::class;
    }

    /**
     * A mail outage must not fail registration: the account exists by this point,
     * and the confirmation page offers to send the link again
     */
    public function sendEmailVerificationNotification()
    {
        try {
            parent::sendEmailVerificationNotification();
        }
        catch(\Throwable $exception) {
            report($exception);
        }
    }

    /**
     * Permanently delete this account and everything personal linked to it. Orders
     * and payments are left alone, as they may need to be kept for tax purposes
     * @return void
     */
    public function closeAccount()
    {
        \DB::transaction(function() {
            $this->beforeClosing();

            \MrJohnMain\Nina\Library\Erasure::forUser($this);

            if(\Schema::hasTable('subscriptions')) {
                foreach($this->subscriptions as $subscription) {
                    $subscription->items()->delete();
                    $subscription->delete();
                }
            }

            static::withoutEvents(fn() => $this->forceDelete());
        });
    }

    /**
     * For a site to remove what only it knows about
     * @return void
     */
    protected function beforeClosing()
    {
    }

    /**
     * Columns that are never taken from a submitted form
     */
    public const PROTECTED_FROM_FORMS = ['id', 'remember_token', 'email_verified_at', 'stripe_id', 'pm_type', 'pm_last_four', 'trial_ends_at', 'deleted_at'];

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
        'email_verified_at' => 'datetime', 'notifications' => 'boolean', 'active' => 'boolean'
    ];

    public $type = 'user';

    public $class_name = 'User';

    /**
     * Constructor sets fillable to all columns
     * @param array [$attributes=[]] Attributes
     */
    public function __construct(array $attributes = []) {
        $this->fillable = \MrJohnMain\Nina\Library\Table::columns($this);

        $id_index = array_search('id', $this->fillable);
        unset($this->fillable[$id_index]); //ID will never be fillable

        parent::__construct($attributes);
    }

    /*
     * Permission relationship
     */
    public function permissions() {
        return $this->hasMany(Permission::class);
    }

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
     * Form responses as recipient relationship
     */
    public function formResponsesAsRecipient() {
        return $this->belongsToMany(FormResponse::class, 'form_response_recipients');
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
     * Is mega
     * @return boolean
     */
    public function isMega() {
        return $this->level > 3;
    }

    /*
     * Get alias
     * @return string
     */
    public function getAliasAttribute($value) {
        return $value ?: $this->name;
    }

    /*
     * Text level
     * @return string
     */
    public function getTextLevelAttribute() {
        switch($this->level) {
            case 1:
                return 'Author';
            case 2:
                return 'Admin';
            case 3:
                return 'Super';
            case 4:
                return 'Mega';
            case 0:
            default:
                return 'Standard';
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

    /*
     * Check for permission
     * @param string $key Permission Key
     * @return boolean
     */
    public function hasPermission($key) {
        if($permission = $this->permissions()->where('key', $key)->first())
            return $permission->granted;

        return false;
    }

    /*
     * Save permissions
     * @param \Request $request Request
     */
    public function savePermissions($request) {

        if($request->permissions && is_array($request->permissions)) {
            foreach($request->permissions as $key => $granted) {
                $permission = $this->permissions()->firstOrNew(['key' => $key]);

                $permission->granted = $granted ? true : false;
                $permission->save();
            }
        }
    }
}
