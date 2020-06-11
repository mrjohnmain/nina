<?php

namespace MrJohnMain\Nina\Http\Controllers\Auth;

use MrJohnMain\Nina\Models\User;
use MrJohnMain\Nina\Models\RegistrationToken;
use MrJohnMain\Nina\Models\LogAccess;
use Illuminate\Http\Request;
use MrJohnMain\Nina\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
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
    protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Show the application registration form.
     *
     * @return \Illuminate\Http\Response
     */
    public function showRegistrationForm(Request $request)
    {
        $view = view()->exists('auth.register') ? view('auth.register') : view('nina::auth.register');

        if($request->code) {
            $registration_token = RegistrationToken::getByCode($request->code);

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
        $validator = Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'code' => ['required', 'string', 'max:255'],
        ]);

        $validator->after(function ($validator) use ($data) {
            $registration_token = RegistrationToken::getByCode($data['code']);

            if(!$registration_token) {
                $validator->errors()->add('code', 'Registration code not found');
            }
            elseif(trim(strtolower($registration_token->email)) != trim(strtolower($data['email']))) {
                $validator->errors()->add('code', 'The provided email address does not match the invitation');
            }
            elseif($registration_token->used) {
                $validator->errors()->add('code', 'That registration code has already been used');
            }
            elseif($registration_token->expired) {
                $validator->errors()->add('code', 'That registration code has expired');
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
        if($registration_token = RegistrationToken::getByCode($data['code'])) {

            $user = User::create([
                'name' => $data['name'],
                'email' => $registration_token->email,
                'level' => $registration_token->level,
                'password' => Hash::make($data['password']),
                'active' => true,
            ]);

            $registration_token->setUsed($user);

            LogAccess::logSuccess($user, 'register');

            return $user;
        }

        return false;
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
