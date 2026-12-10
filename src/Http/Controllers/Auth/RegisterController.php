<?php

namespace MrJohnMain\Nina\Http\Controllers\Auth;

use MrJohnMain\Nina\Models\User;
use MrJohnMain\Nina\Models\RegistrationToken;
use MrJohnMain\Nina\Models\LogAccess;
use Illuminate\Http\Request;
use MrJohnMain\Nina\Http\Controllers\Controller;
use MrJohnMain\Nina\Providers\RouteServiceProvider;
use Illuminate\Support\Facades\Validator;
use Illuminate\Foundation\Auth\RegistersUsers;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    protected function redirectTo()
    {
        return config('nina.registration.redirect', '/');
    }

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
        $this->middleware(\Illuminate\Routing\Middleware\ThrottleRequests::class . ':10,1,register')->only('register');
    }

    /**
     * Show the application registration form.
     *
     * @return \Illuminate\Http\Response
     */
    public function showRegistrationForm(Request $request)
    {
        $view = view()->exists('auth.register') ? view('auth.register') : view('nina::auth.register');

        if($request->reference) {
            $registration_token = RegistrationToken::getByReference($request->reference);

            if(!$registration_token)
                return redirect()->route('home')->withError('Registration code not found');

            if($registration_token->used)
                return redirect()->route('home')->withError('That registration code has already been used');

            if($registration_token->expired)
                return redirect()->route('home')->withError('That registration code has expired');
        
            return $view->with('title', 'Register')
                            ->with('registration_token', $registration_token);
        }

        return $view->with('title', 'Register');
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        if($this->isOpenRegistration($data)) {
            $rules = [
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
                'password' => ['required', 'string', 'min:8', 'confirmed'],
            ];

            if(config('nina.registration.captcha') && !app()->isLocal()) {
                $rules['g-recaptcha-response'] = ['required', 'captcha'];
            }

            return Validator::make($data, $rules, [
                'g-recaptcha-response.required' => 'Please confirm that you are not a robot',
                'g-recaptcha-response.captcha' => 'Please confirm that you are not a robot',
            ]);
        }

        $validator = Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'reference' => ['required', 'string', 'max:255'],
        ]);

        $validator->after(function ($validator) use ($data) {
            $registration_token = RegistrationToken::getByReference($data['reference']);

            if(!$registration_token) {
                $validator->errors()->add('reference', 'Registration code not found');
            }
            elseif(trim(strtolower($registration_token->email)) != trim(strtolower($data['email']))) {
                $validator->errors()->add('reference', 'The provided email address does not match the invitation');
            }
            elseif($registration_token->used) {
                $validator->errors()->add('reference', 'That registration code has already been used');
            }
            elseif($registration_token->expired) {
                $validator->errors()->add('reference', 'That registration code has expired');
            }
        });

        return $validator;
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \MrJohnMain\Nina\Models\User
     */
    protected function create(array $data)
    {
        if($this->isOpenRegistration($data)) {
            $user = \MrJohnMain\Nina\Helpers\User::model()::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => \Illuminate\Support\Facades\Hash::make($data['password']),
                'active' => true,
            ]);

            LogAccess::logSuccess($user, 'register');

            return $user;
        }

        if($registration_token = RegistrationToken::getByReference($data['reference'])) {

            if($user = $registration_token->redeem($data['name'], $data['password'])) {
                // The invitation reached them, which proves the address
                $user->markEmailAsVerified();

                LogAccess::logSuccess($user, 'register');

                return $user;
            }
        }

        return false;
    }

    /**
     * Check for someone registering without an invitation, where that is allowed
     * @param array $data Data
     * @return boolean
     */
    protected function isOpenRegistration(array $data) {
        return config('nina.registration.mode') === 'open' && empty($data['reference']);
    }

    /**
     * The user has been registered.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  mixed  $user
     * @return mixed
     */
    protected function registered(Request $request, $user)
    {
        return redirect($this->redirectPath())->with('message', 'Thank you, your registration is now complete');
    }
}
