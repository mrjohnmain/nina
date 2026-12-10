<?php

namespace MrJohnMain\Nina\Http\Controllers\Auth;

use Illuminate\Http\Request;
use MrJohnMain\Nina\Http\Controllers\Controller;
use MrJohnMain\Nina\Providers\RouteServiceProvider;
use Illuminate\Validation\ValidationException;
use Illuminate\Foundation\Auth\AuthenticatesUsers;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers {
        attemptLogin as coreAttemptLogin;
    }

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    /**
     * Show the application's login form.
     *
     * @return \Illuminate\Http\Response
     */
    public function showLoginForm()
    {
        $view = view()->exists('auth.login') ? view('auth.login') : view('nina::auth.login');

        return $view->with('title', 'Login');
    }

    /**
     * Attempt to log the user into the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return bool
     */
    protected function attemptLogin(Request $request)
    {
        if($request->email && $request->password) {
            if($user = \MrJohnMain\Nina\Helpers\User::model()::where('email', $request->email)->first()) {

                if(!$user->active) {
                    \MrJohnMain\Nina\Models\LogAccess::logFailure($user, 'login', 'User inactive');
                    return $this->sendInactiveLoginResponse($request);
                }

                if($this->coreAttemptLogin($request)) {
                    \MrJohnMain\Nina\Models\LogAccess::logSuccess($user, 'login');
                    return true;
                }
            }
        }

        return false;
    }

    /**
     * Get the inactive login response instance.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Symfony\Component\HttpFoundation\Response
     *
     * @throws ValidationException
     */
    protected function sendInactiveLoginResponse(Request $request)
    {
        throw ValidationException::withMessages([
            $this->username() => ['Your user account is not active'],
        ]);
    }

    /**
     * The user has logged out of the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return mixed
     */
    protected function loggedOut(Request $request)
    {
        return redirect()->route('home')->with('message', 'You have been logged out');
    }
    
}
