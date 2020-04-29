<?php

namespace MrJohnMain\Nina\Http\Controllers;

use MrJohnMain\Nina\Models\User;
use MrJohnMain\Nina\Http\Requests\Profile as ProfileRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UserController extends \MrJohnMain\Nina\Http\Controllers\Controller
{
    /**
     * Edit the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function edit(Request $request)
    {
        $view = view()->exists('user.edit') ? view('user.edit') : view('nina::user.edit');

        return $view->with('title', 'Profile');
    }

    /**
     * Update the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function update(ProfileRequest $request)
    {
        $input = [
            'name' => $request->name,
            'email' => $request->email,
        ];

        if($request->password)
            $input['password'] = \Hash::make($request->password);

        if(\Auth::user()->update($input)) {
            \Auth::user()->saveAddress($request);
            return $this->sendSuccess('Your profile has been updated');
        }

        return $this->sendFailure();
    }
}
