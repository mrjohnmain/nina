<?php

namespace MrJohnMain\Nina\Http\Controllers;

use MrJohnMain\Nina\Models\User;
use MrJohnMain\Nina\Http\Requests\Profile as ProfileRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UserController extends \MrJohnMain\Nina\Http\Controllers\Controller
{
    /**
     * Show the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function show(Request $request, $user_id)
    {
        return redirect()->route('user.edit', $user_id);
    }

    /**
     * Edit the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function edit(Request $request, $user_id)
    {
        if($user = User::find($user_id)) {
            return view('nina::user.edit')
                        ->with('title', 'Profile');
        }

        abort(404);
    }

    /**
     * Update the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function update(ProfileRequest $request, $user_id)
    {
        if($user = User::find($user_id)) {

            $input = [
                'name' => $request->name,
                'email' => $request->email,
            ];

            if($request->password)
                $input['password'] = \Hash::make($request->password);

            if($user->update($input)) {
                $user->saveAddress($request);
                return $this->sendSuccess('Your profile has been updated');
            }

            return $this->sendFailure();
        }

        abort(404);
    }
}
