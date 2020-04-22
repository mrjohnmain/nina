<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin\User;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AddressController extends \MrJohnMain\Nina\Http\Controllers\Controller
{
    /**
     * Show the user address listing.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request, $id)
    {
        if($user = \MrJohnMain\Nina\Models\User::find($id)) {
            return view('nina::admin.user.address.index')
                        ->with('title', 'User Options')
                        ->with('user', $user);
        }

        abort(404);
    }

    /**
     * Create new user address
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function create(Request $request, $id)
    {
        if($user = \MrJohnMain\Nina\Models\User::find($id)) {

            return view('nina::admin.user.address.create')
                        ->with('user', $user)
                        ->with('address', new \MrJohnMain\Nina\Models\Address())
                        ->with('index', $request->index ?: 0);
        }

        abort(404);
    }

    /**
     * Update user address
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function store(Request $request, $user_id)
    {
        if($user = \MrJohnMain\Nina\Models\User::find($id)) {

            if($user->addresses()->create($request->all()))
                return $this->sendSuccess('The Address has been created');

            return $this->sendFailure();
        }

        abort(404);
    }

    /**
     * Edit user address
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function edit(Request $request, $user_id, $address_id)
    {
        if($user = \MrJohnMain\Nina\Models\User::find($id)) {

            if($address = $user->addresses()->where('addresss.id', $address_id)->first()) {

                return view('nina::admin.user.address.edit')
                            ->with('user', $user)
                            ->with('address', $address)
                            ->with('index', $request->index ?: 0);
            }
        }

        abort(404);
    }

    /**
     * Update user address
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function update(Request $request, $user_id, $address_id)
    {
        if($user = \MrJohnMain\Nina\Models\User::find($id)) {

            if($address = $user->addresses()->where('addresss.id', $address_id)->first()) {

                if($address->update($request->all()))
                    return $this->sendSuccess('The Address has been updated');

                return $this->sendFailure();
            }
        }

        abort(404);
    }

    /**
     * Delete user address
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function destroy(Request $request, $user_id, $address_id)
    {
        if($user = \MrJohnMain\Nina\Models\User::find($id)) {

            if($address = $user->addresses()->where('addresss.id', $address_id)->first()) {

                $address->delete();
                
                return $this->sendSuccess('The Address has been deleted');
            }
        }

        abort(404);
    }
}
