<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

use MrJohnMain\Nina\Models\RegistrationToken;
use MrJohnMain\Nina\Http\Requests\RegistrationToken as RegistrationTokenRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class RegistrationTokenController extends \MrJohnMain\Nina\Http\Controllers\Controller
{
    /**
     * Show the Registration Token dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        return view('nina::admin.registration-token.index')
                    ->with('title', 'Registration Tokens')
                    ->with('registration_tokens', RegistrationToken::unused()->get());
    }

    /**
     * Show the Registration Token list.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function list()
    {
        return view('nina::admin.registration-token.list')
                    ->with('registration_tokens', RegistrationToken::unused()->get());
    }

    /**
     * Create a record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function create(Request $request)
    {
        return view('nina::admin.registration-token.create')
                    ->with('title', 'Create New Registration Token');
    }

    /**
     * Store a record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function store(RegistrationTokenRequest $request)
    {
        if($registration_token = RegistrationToken::create($request->all())) {
            $registration_token->send($request->expires_at);

            return $this->sendSuccess('The Registration Token has been created');
        }

        abort(404);
    }

    /**
     * Show the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function show(Request $request, $registration_token_id)
    {
        if($registration_token = RegistrationToken::find($registration_token_id)) {
            return view('nina::admin.registration-token.show')
                        ->with('title', 'Editing ' . $registration_token->name)
                        ->with('registration_token', $registration_token);
        }

        abort(404);
    }

    /**
     * Edit the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function edit(Request $request, $registration_token_id)
    {
        if($registration_token = RegistrationToken::find($registration_token_id)) {
            return view('nina::admin.registration-token.edit')
                        ->with('title', 'Editing ' . $registration_token->name)
                        ->with('registration_token', $registration_token);
        }

        abort(404);
    }

    /**
     * Update the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function update(RegistrationTokenRequest $request, $registration_token_id)
    {
        if($registration_token = RegistrationToken::find($registration_token_id)) {

            if($registration_token->update($request->all()))
                return $this->sendSuccess('The Registration Token has been updated');

            return $this->sendFailure();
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

    /**
     * Resend
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function resend(Request $request, $registration_token_id)
    {
        if($registration_token = RegistrationToken::find($registration_token_id)) {
            $registration_token->resend();

            return $this->sendSuccess('The Registration Token has been resent');
        }

        abort(404);
    }
}
