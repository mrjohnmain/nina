<?php

namespace MrJohnMain\Nina\Http\Controllers;

use Illuminate\Http\Request;
use MrJohnMain\Nina\Exceptions\CheckoutException;
use MrJohnMain\Nina\Http\Requests\Checkout as CheckoutRequest;
use MrJohnMain\Nina\Library\Basket;
use MrJohnMain\Nina\Library\Checkout;
use MrJohnMain\Nina\Library\StripePayments;
use MrJohnMain\Nina\Models\Order;

class CheckoutController extends Controller
{
    use \MrJohnMain\Nina\Traits\Controller\Purchases;

    /**
     * Ask for the customer's details
     *
     * @return \Illuminate\Contracts\Support\Renderable|\Illuminate\Http\RedirectResponse
     */
    public function index(StripePayments $stripe)
    {
        $basket = Basket::current();

        if(!$basket?->items()->exists()) {
            return redirect()->route('basket.index');
        }

        if($this->needsAccount()) {
            return redirect()->guest(route('login'));
        }

        if(!\Auth::check()) {
            // Anyone who logs in from here comes back
            redirect()->setIntendedUrl(route('checkout.index'));
        }

        $view = view()->exists('checkout.index') ? view('checkout.index') : view('nina::checkout.index');
        $methods = Checkout::deliveryMethods(null, $basket);
        $address = \Auth::user()?->address_delivery;
        $country = old('country.' . (old('use_address_billing', 1) ? 'billing' : 'delivery'), $address?->country) ?: array_key_first(Checkout::countries());
        $chosen = old('delivery_method', array_key_first(Checkout::deliveryMethods($country, $basket)));

        return $view->with('title', 'Checkout')
                    ->with('basket', $basket)
                    ->with('totals', $basket->totals($chosen))
                    ->with('delivery_totals', collect($methods)->map(fn($method, $key) => $basket->totals($key)))
                    ->with('delivery_methods', $methods)
                    ->with('delivery_method', $chosen)
                    ->with('countries', Checkout::countries())
                    ->with('available', $stripe->available());
    }

    /**
     * Place the order, and go to pay for it
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(CheckoutRequest $request, Checkout $checkout, StripePayments $stripe)
    {
        if($this->needsAccount()) {
            return redirect()->guest(route('login'));
        }

        return $this->attemptPurchase($request, function() use ($request, $checkout, $stripe) {
            if(!$basket = Basket::current()) {
                throw new CheckoutException('Your basket is empty.');
            }

            if(!$stripe->available() && $basket->totals($request->delivery_method)->total > 0) {
                throw new CheckoutException('We cannot take payments just yet.');
            }

            $details = $request->details();

            if($user = $request->user()) {
                $user->saveAddress($request);
                $details['address_id'] = $user->address_delivery->id;
            }

            return redirect()->away($checkout->pay($checkout->place($basket, $details, $request->delivery_method)));
        }, 'checkout.index');
    }

    /**
     * Back from paying. Stripe's webhook may not have arrived yet, so ask rather than wait
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function complete(Checkout $checkout, $reference)
    {
        $order = $this->order($reference);

        try {
            $checkout->sync($order);
        }
        catch(CheckoutException) {
            // The webhook will still settle it, and the order's page says that it is being confirmed
        }

        return redirect()->to($order->url);
    }

    /**
     * Back without paying
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function cancel(Request $request, Checkout $checkout, $reference)
    {
        $order = $this->order($reference);

        return $this->attemptPurchase($request, fn() => $checkout->abandon($order)
            ? redirect()->route('basket.index')->with('message', 'You have not been charged, and your basket is still here.')
            : redirect()->to($order->url));
    }

    private function needsAccount()
    {
        return !\Auth::check() && !config('nina.commerce.guest-checkout');
    }

    private function order($reference)
    {
        return Order::where('reference', $reference)->firstOrFail();
    }
}
