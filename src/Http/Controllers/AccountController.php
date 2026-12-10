<?php

namespace MrJohnMain\Nina\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use MrJohnMain\Nina\Library\Billing;
use Throwable;

class AccountController extends Controller
{
    public function show(Request $request, Billing $billing)
    {
        $view = view()->exists('account.show') ? view('account.show') : view('nina::account.show');

        return $view->with('title', 'Your account')
                    ->with('account', $request->user())
                    ->with('billing_available', $billing->available())
                    ->with('just_subscribed', $request->boolean('subscribed'));
    }

    public function destroy(Request $request, Billing $billing)
    {
        $user = $request->user();

        if(!Hash::check((string) $request->input('password'), (string) $user->password)) {
            throw ValidationException::withMessages(['password' => 'That password is not correct.'])->errorBag('close');
        }

        if($user->isAdmin()) {
            throw ValidationException::withMessages(['password' => 'Admin accounts cannot be closed from here. Ask another admin to remove yours.'])->errorBag('close');
        }

        // Nothing is deleted until billing has stopped, so no one is charged for an account they cannot reach
        try {
            $billing->cancelNow($user);
        }
        catch(Throwable $exception) {
            report($exception);

            throw ValidationException::withMessages(['password' => 'We could not cancel your subscription, so your account has not been closed. Please try again shortly.'])->errorBag('close');
        }

        $user->closeAccount();

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('message', config('nina.account.closed-message'));
    }
}
