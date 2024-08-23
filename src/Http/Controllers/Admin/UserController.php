<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

use Illuminate\Http\Request;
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

        if($user = forward_static_call([$this->getClassName(), 'find'], $id)) {

            if($user->level > \Auth::user()->level)
                return $this->sendFailure('You cannot edit any user with a higher admin level than yourself');

            $input = $request->all();

            if($request->password)
                $input['password'] = \Hash::make($request->password);

            if($user->update($input)) {
                return $this->sendSuccess('The User has been updated');
            }

            return $this->sendFailure();
        }

        abort(404);
    }

    /**
     * Get datatables
     * @return \Collection
     */
    public function data(Request $request) {
        return $this->datatables()
                        ->addColumn('text_level', function($user) {
                            return $user->text_level;
                        })
                        ->toJson();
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

    /**
     * Generate model class name
     * @return string
     */
    protected function getClassName() {
        return config('auth.providers.users.model', '\MrJohnMain\Nina\Models\\' . $this->getBaseName());
    }
}
