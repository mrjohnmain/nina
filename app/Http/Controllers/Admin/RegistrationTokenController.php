<?php

namespace App\Http\Controllers\Admin;

use App\RegistrationToken;
use App\Http\Requests\RegistrationToken as RegistrationTokenRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class RegistrationTokenController extends \App\Http\Controllers\Controller
{
    /**
     * Show the Registration Token dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        return view('admin.registration-token.index')
                    ->with('title', 'Registration Tokens')
                    ->with('registration_tokens', RegistrationToken::get());
    }
    /**
     * Show the Registration Token list.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function list()
    {
        return view('admin.registration-token.list')
                    ->with('registration_tokens', RegistrationToken::get());
    }

    /**
     * Create a record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function create(Request $request)
    {
        return view('admin.registration-token.create')
                    ->with('title', 'Create New Registration Token')
                    ->with('code', \App\Helper\RegistrationToken::generateCode());
    }

    /**
     * Store a record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function store(RegistrationTokenRequest $request)
    {
        if($registration_token = RegistrationToken::create($request->all())) {
            $registration_token->notify(new \App\Notifications\RegistrationToken());
            return $this->sendSuccess('The Registration Token has been created');
        }

        abort(404);
    }

    /**
     * Delete the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function destroy(Request $request, $registration_token_id)
    {
        if($registration_token = RegistrationToken::find($registration_token_id)) {
            $registration_token->delete();

            return $this->sendSuccess('The Registration Token has been deleted');
        }

        abort(404);
    }
}
