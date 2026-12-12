<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

use Illuminate\Http\Request;
use MrJohnMain\Nina\Http\Requests\User as UserRequest;

class UserController extends Controller
{
    /**
     * Store a new user
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function store(Request $request)
    {
        $request = resolve($this->getRequestClassName());
        $request->validated();
        $this->validateParameters($request, \MrJohnMain\Nina\Helpers\User::newModel());

        if(\DB::transaction(fn() => forward_static_call([$this->getClassName(), 'create'], $this->userInput($request)))) {
            return $this->sendSuccess('The User has been created');
        }

        return $this->sendFailure();
    }

    /**
     * Update the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function update(Request $request, $id)
    {
        $request = resolve($this->getRequestClassName());
        $request->validated();
        $this->validateParameters($request, \MrJohnMain\Nina\Helpers\User::model()::find($id) ?? abort(404));

        if($user = forward_static_call([$this->getClassName(), 'find'], $id)) {

            if($user->level > \Auth::user()->level)
                return $this->sendFailure('You cannot edit any user with a higher admin level than yourself');

            if(\DB::transaction(fn() => $user->update($this->userInput($request)))) {
                return $this->sendSuccess('The User has been updated');
            }

            return $this->sendFailure();
        }

        abort(404);
    }

    /**
     * Form input that is safe to write to a user
     * @param \Illuminate\Http\Request $request Request
     * @return array
     */
    protected function userInput($request)
    {
        $input = $request->except(\MrJohnMain\Nina\Models\User::PROTECTED_FROM_FORMS);

        unset($input['password']);

        if($request->password) {
            $input['password'] = \Hash::make($request->password);
        }

        return $input;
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
