<?php

namespace MrJohnMain\Nina\Http\Controllers\Auth;

use Illuminate\Http\Request;

class AjaxController extends \Controller
{
    use \MrJohnMain\Nina\Traits\Controller\JSON;

    /**
     * Keep the session alive, and any messages it is holding
     *
     * @return \Illuminate\Http\Response
     */
    public function ping()
    {
        session()->reflash();

        return response()->json('OK');
    }

    /**
     * Handle a login request to the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function login(Request $request)
    {
        $validator = \Validator::make($request->all(), [
            'email' => 'required',
            'password' => 'required',
            'user_id' => 'required'
        ]);

        $user = \MrJohnMain\Nina\Helpers\User::model()::find($request->user_id);

        if ($validator->fails()) {
            \MrJohnMain\Nina\Models\LogAccess::logFailure($user ?: $request->email, 'restore', 'Missing email / password');
            return $this->sendFailure('Unknown username / password');
        }

        if(!$user) {
            \MrJohnMain\Nina\Models\LogAccess::logFailure($request->email, 'restore', 'Unknown user ID');
            return $this->sendFailure('Unknown username / password');
        }

        if($user->email != trim($request->email)) {
            \MrJohnMain\Nina\Models\LogAccess::logFailure($user, 'restore', 'Different account');

            return $this->sendFailure('Unknown username / password');
        }

        $credentials = ['email' => trim($request->email), 'password' => $request->password, 'active' => true];

        if (\Auth::attempt($credentials, $request->filled('remember'))) {
            \MrJohnMain\Nina\Models\LogAccess::logSuccess($user, 'restore');

            return $this->sendSuccess('Your session has been restored');
        }

        \MrJohnMain\Nina\Models\LogAccess::logFailure($user ?: $request->email, 'restore', 'Bad password');
        return $this->sendFailure('Unknown username / password');
    }
}
