<?php

namespace MrJohnMain\Nina\Http\Controllers;

use Illuminate\Http\Request;
use MrJohnMain\Nina\Library\Billing;
use Throwable;

class BillingController extends Controller
{
    public function pricing(Billing $billing)
    {
        $view = view()->exists('pricing.index') ? view('pricing.index') : view('nina::pricing.index');

        return $view->with('title', 'Pricing')
                    ->with('plans', config('nina.plans'))
                    ->with('billing_available', $billing->available());
    }

    public function checkout(Request $request, Billing $billing)
    {
        if($request->user()->onPaidPlan()) {
            return redirect()->route('account');
        }

        return $this->toStripe(fn() => $billing->checkoutUrl($request->user()), $billing);
    }

    public function portal(Request $request, Billing $billing)
    {
        if(!$request->user()->hasStripeId()) {
            return redirect()->route('pricing');
        }

        return $this->toStripe(fn() => $billing->portalUrl($request->user()), $billing);
    }

    protected function toStripe(callable $address, Billing $billing)
    {
        if(!$billing->available()) {
            return redirect()->route('pricing')->withError('Paid plans are not available just yet.');
        }

        try {
            return redirect()->away($address());
        }
        catch(Throwable $exception) {
            report($exception);

            return redirect()->route('pricing')->withError('We could not reach our payment provider. Please try again in a few minutes.');
        }
    }
}
