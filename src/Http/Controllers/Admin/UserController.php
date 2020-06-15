<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

use MrJohnMain\Nina\Models\User;
use MrJohnMain\Nina\Http\Requests\User as UserRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UserController extends \MrJohnMain\Nina\Http\Controllers\Controller
{
    /**
     * Show the User dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        return view('nina::admin.user.index')
                    ->with('title', 'Users')
                    ->with('users', User::get());
    }
    /**
     * Show the User list.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function list()
    {
        return view('nina::admin.user.list')
                    ->with('users', User::get());
    }

    /**
     * Create a record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function create(Request $request)
    {
        return view('nina::admin.user.create')
                    ->with('title', 'Create New User');
    }

    /**
     * Store a record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function store(UserRequest $request)
    {
        if($user = User::create($request->all())) {
            $user->saveAddress($request);

            $user->notify(new \MrJohnMain\Nina\Notifications\User\Password());
            return $this->sendSuccess('The user has been created');
        }

        abort(404);
    }

    /**
     * Show the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function show(Request $request, $user_id)
    {
        if($user = User::find($user_id)) {
            return view('nina::admin.user.show')
                        ->with('title', 'Editing ' . $user->name)
                        ->with('user_record', $user);
        }

        abort(404);
    }

    /**
     * Edit the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function edit(Request $request, $user_id)
    {
        if($user = User::find($user_id)) {

            if($user->level > \Auth::user()->level)
                return $this->sendFailure('You cannot edit any user with a higher admin level than yourself');

            return view('nina::admin.user.edit')
                        ->with('title', 'Editing ' . $user->name)
                        ->with('user_record', $user);
        }

        abort(404);
    }

    /**
     * Update the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function update(UserRequest $request, $user_id)
    {
        if($user = User::find($user_id)) {

            if($user->level > \Auth::user()->level)
                return $this->sendFailure('You cannot edit any user with a higher admin level than yourself');

            $input = [
                'name' => $request->name,
                'email' => $request->email,
                'level' => $request->level,
                'active' => $request->active ? true : false,
                'notifications' => $request->notifications ? true : false,
                'all_categories' => $request->all_categories ? true : false,
            ];

            if($request->password1)
                $input['password'] = \Hash::make($request->password1);

            if($user->update($input)) {
                $user->saveAddress($request);

                return $this->sendSuccess('The User has been updated');
            }

            return $this->sendFailure();
        }

        abort(404);
    }

    /**
     * Delete the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function destroy(Request $request, $user_id)
    {
        if($user = User::find($user_id)) {

            if($user->level > \Auth::user()->level)
                return $this->sendFailure('You cannot edit any user with a higher admin level than yourself');

            $user->delete();

            return $this->sendSuccess('The user has been deleted');
        }

        abort(404);
    }
}
