<?php

namespace MrJohnMain\Nina\Observers;

use MrJohnMain\Nina\Models\RegistrationToken;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class RegistrationTokenObserver
{
    /**
     * Handle the "creating" event.
     *
     * @param  \MrJohnMain\Nina\Models\RegistrationToken  $registration_token
     * @return void
     */
    public function creating(RegistrationToken $registration_token)
    {
        while(!$registration_token->code || RegistrationToken::getByCode($registration_token->code)) {
            $registration_token->code = substr(md5(mt_rand()), 0, 8);
        }

        $registration_token->user_id = 0;
    }

    /**
     * Handle the registration_token "saved" event.
     *
     * @param  \MrJohnMain\Nina\Models\RegistrationToken  $registration_token
     * @return void
     */
    public function saved(RegistrationToken $registration_token)
    {
        if($registration_token->all_categories) {
            $registration_token->categories()->detach();
        }
    
        if(request()->category_id && is_array(request()->category_id)) {
            $registration_token->categories()->sync(request()->category_id);
        }
    }
}
