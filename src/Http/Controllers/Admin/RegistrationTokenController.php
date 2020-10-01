<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

use Illuminate\Http\Request;
use MrJohnMain\Nina\Models\RegistrationToken;

class RegistrationTokenController extends Controller
{
    protected $default_sort_column = 'email';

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
