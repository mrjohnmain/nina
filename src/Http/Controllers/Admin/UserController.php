<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

use Illuminate\Http\Request;
use MrJohnMain\Nina\Models\User;
use MrJohnMain\Nina\Http\Requests\User as UserRequest;

class UserController extends Controller
{
    /**
     * Update the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function update(Request $request, $id)
    {
        $request = resolve($this->getRequestClassName());
        $request->validated();

        if($user = User::find($id)) {

            if($user->level > \Auth::user()->level)
                return $this->sendFailure('You cannot edit any user with a higher admin level than yourself');

            $input = [
                'name' => $request->name,
                'email' => $request->email,
                'alias' => $request->alias,
                'role' => $request->role,
                'level' => $request->level,
                'active' => $request->active ? true : false,
                'notifications' => $request->notifications ? true : false,
                'all_categories' => $request->all_categories ? true : false,
            ];

            if($request->password1)
                $input['password'] = \Hash::make($request->password1);

            if($user->update($input)) {
                return $this->sendSuccess('The User has been updated');
            }

            return $this->sendFailure();
        }

        abort(404);
    }

    /**
     * Check if can edit
     * @param \MrJohnMain\Nina\Models\User $user User
     * @return boolean
     */
    protected function canEdit($user)
    {
        return $user->level <= \Auth::user()->level;
    }

    /**
     * Check if can delete
     * @param \MrJohnMain\Nina\Models\User $user User
     * @return boolean
     */
    protected function canDelete($user)
    {
        return $this->canEdit($user);
    }
}
