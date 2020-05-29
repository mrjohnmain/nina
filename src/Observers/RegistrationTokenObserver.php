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
     * Handle the "saving" event.
     *
     * @param  \MrJohnMain\Nina\Models\RegistrationToken  $registration_token
     * @return void
     */
    public function saving(RegistrationToken $registration_token)
    {
    }

    /**
     * Handle the registration_token "created" event.
     *
     * @param  \MrJohnMain\Nina\Models\RegistrationToken  $registration_token
     * @return void
     */
    public function saved(RegistrationToken $registration_token)
    {
    }

    /**
     * Handle the registration_token "updated" event.
     *
     * @param  \MrJohnMain\Nina\Models\RegistrationToken  $registration_token
     * @return void
     */
    public function updated(RegistrationToken $registration_token)
    {
        
    }

    /**
     * Handle the registration_token "deleted" event.
     *
     * @param  \MrJohnMain\Nina\Models\RegistrationToken  $registration_token
     * @return void
     */
    public function deleted(RegistrationToken $registration_token)
    {
        //
    }

    /**
     * Handle the registration_token "restored" event.
     *
     * @param  \MrJohnMain\Nina\Models\RegistrationToken  $registration_token
     * @return void
     */
    public function restored(RegistrationToken $registration_token)
    {
        //
    }

    /**
     * Handle the registration_token "force deleted" event.
     *
     * @param  \MrJohnMain\Nina\Models\RegistrationToken  $registration_token
     * @return void
     */
    public function forceDeleted(RegistrationToken $registration_token)
    {
        //
    }
}
