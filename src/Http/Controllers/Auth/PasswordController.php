<?php

namespace MrJohnMain\Nina\Http\Controllers\Auth;

use Illuminate\Http\Request;
use MrJohnMain\Nina\Http\Requests\Password as PasswordRequest;
use MrJohnMain\Nina\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class PasswordController extends Controller
{
    /**
     * Show the application registration form.
     *
     * @return \Illuminate\Http\Response
     */
    public function set(Request $request, $user_id)
    {
        if($user = \MrJohnMain\Nina\Helpers\User::model()::find($user_id)) {
            if($user->password)
                return redirect()->route('login')->with('message', 'That account has already been setup');

            $view = view()->exists('auth.passwords.set') ? view('auth.passwords.set') : view('nina::auth.passwords.set');

            return $view->with('user', $user)
                        ->with('action', \URL::temporarySignedRoute('password.do-set', now()->addHour(), [$user->id]))
                        ->with('title', 'Set Password');
        }

        abort(404);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \MrJohnMain\Nina\Models\User
     */
    public function doSet(PasswordRequest $request, $user_id)
    {
        if($user = \MrJohnMain\Nina\Helpers\User::model()::find($user_id)) {
            if($user->password)
                return redirect()->route('home')->with('message', 'That account has already been setup');

            if($user->email != trim($request->email) || !$user->active)
                return redirect()->back()->with('error', 'The email address does not match the user');

            $user->update(['password' => Hash::make($request->password)]);

            \Auth::login($user);

            return redirect()->route('home')->with('message', 'Password Set Successfully');
        }

        abort(404);
    }
}
