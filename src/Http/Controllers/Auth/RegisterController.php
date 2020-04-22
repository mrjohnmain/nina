<?php

namespace MrJohnMain\Nina\Http\Controllers\Auth;

use MrJohnMain\Nina\Models\User;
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
        return view('nina::auth.register')->with('code', $request->code ?: '');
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
            if(!\MrJohnMain\Nina\Models\RegistrationToken::where('email', trim($data['email']))
                                        ->where('code', trim($data['code']))
                                        ->whereNull('used_at')
                                        ->count()) {
                $validator->errors()->add('code', 'Invalid Token');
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
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'active' => true,
        ]);

        if($token = \MrJohnMain\Nina\Models\RegistrationToken::where('email', trim($data['email']))->where('code', $data['code'])->whereNull('used_at')->first()) {
            $token->update(['user_id' => $user->id, 'used_at' => now()]);
        }

        \MrJohnMain\Nina\Models\LogAccess::logSuccess($user, 'register');

        return $user;
    }
}
