<?php

namespace MrJohnMain\Nina\Library;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use MrJohnMain\Nina\Exceptions\CheckoutException;
use MrJohnMain\Nina\Models\Basket as BasketModel;

/**
 * The current visitor's basket, whether or not they have logged in.
 *
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Basket {

    protected const SESSION_KEY = 'nina.basket';

    protected const TOKEN_LENGTH = 40;

    /**
     * Their basket, if they have one
     * @return \MrJohnMain\Nina\Models\Basket|null
     */
    public static function current() {
        if(Auth::check()) {
            return BasketModel::open()->where('user_id', Auth::id())->latest('id')->first();
        }

        $token = session(self::SESSION_KEY);

        return $token ? BasketModel::open()->whereNull('user_id')->where('token', $token)->first() : null;
    }

    /**
     * How many things are in their basket
     * @return integer
     */
    public static function count() {
        return (int) self::current()?->items()->sum('quantity');
    }

    /**
     * Add something to their basket, which is created if they have none
     * @param \MrJohnMain\Nina\Models\Product $product Product
     * @param iterable $options One option of each type it has
     * @param integer [$quantity=1] How many more
     * @return \MrJohnMain\Nina\Models\BasketItem
     * @throws CheckoutException if it cannot be bought
     */
    public static function add($product, $options = [], $quantity = 1) {
        return DB::transaction(function() use ($product, $options, $quantity) {
            $basket = self::current() ?: self::create();

            // Two clicks at once must add to one line, not make two
            BasketModel::whereKey($basket->id)->lockForUpdate()->first();

            $item = self::lineFor($basket, $product, $options);

            if($item) {
                return self::setQuantity($item, $item->quantity + $quantity);
            }

            // Its options are checked before there is a line to save them against
            $item = $basket->items()->make(['product_id' => $product->id])->setRelation('options', \Illuminate\Database\Eloquent\Collection::make($options));
            self::setQuantity($item, $quantity)->options()->attach(collect($options)->pluck('id'));

            return $item;
        });
    }

    /**
     * Change how many of something there are
     * @param \MrJohnMain\Nina\Models\BasketItem $item Basket item
     * @param integer $quantity How many there should be
     * @return \MrJohnMain\Nina\Models\BasketItem
     * @throws CheckoutException if there cannot be that many
     */
    public static function setQuantity($item, $quantity) {
        $item->quantity = $quantity;
        $item->vat_rate_id = $item->product?->vat_rate_id;

        if($problem = $item->problem) {
            throw new CheckoutException($problem);
        }

        $item->save();

        return $item;
    }

    /**
     * Keep what someone chose before they logged in
     * @param \MrJohnMain\Nina\Models\User $user Who has logged in
     * @return void
     */
    public static function claim($user) {
        if(!request()->hasSession() || !($token = session()->pull(self::SESSION_KEY))) {
            return;
        }

        DB::transaction(function() use ($user, $token) {
            $guest = BasketModel::open()->whereNull('user_id')->where('token', $token)->lockForUpdate()->first();
            $own = BasketModel::open()->where('user_id', $user->id)->latest('id')->lockForUpdate()->first();

            if(!$guest) {
                return;
            }

            if(!$own) {
                $guest->update(['user_id' => $user->id, 'token' => null]);

                return;
            }

            foreach($guest->items as $item) {
                $same = $item->product ? self::lineFor($own, $item->product, $item->options) : null;

                if($same) {
                    $same->update(['quantity' => min($same->quantity + $item->quantity, config('nina.commerce.max-quantity'))]);
                }
                else {
                    $item->update(['basket_id' => $own->id]);
                }
            }

            $own->update(['voucher_id' => $own->voucher_id ?: $guest->voucher_id]);
            $guest->delete();
        });
    }

    protected static function lineFor($basket, $product, $options) {
        return $basket->items()->where('product_id', $product->id)->with('options')->get()->first(fn($item) => $item->isFor($product, $options));
    }

    protected static function create() {
        if(Auth::check()) {
            return BasketModel::create(['user_id' => Auth::id()]);
        }

        $token = \Str::random(self::TOKEN_LENGTH);
        session([self::SESSION_KEY => $token]);

        return BasketModel::create(['token' => $token]);
    }
}
