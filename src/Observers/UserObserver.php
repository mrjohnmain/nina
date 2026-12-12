<?php

namespace MrJohnMain\Nina\Observers;

use MrJohnMain\Nina\Models\User;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class UserObserver
{
    /**
     * Handle the order "saving" event.
     *
     * @param  \MrJohnMain\Nina\Models\User  $user
     * @return void
     */
    public function saving(User $user)
    {
        if($user->level < 2) {
            $user->notifications = false;
        }
    }
    /**
     * Handle the order "created" event.
     *
     * @param  \MrJohnMain\Nina\Models\User  $user
     * @return void
     */
    public function created(User $user)
    {
        if(!$user->password) {
            $user->notify(new \MrJohnMain\Nina\Notifications\User\Password());
        }
    }

    /**
     * Handle the user "saved" event.
     *
     * @param  \MrJohnMain\Nina\Models\User  $user
     * @return void
     */
    public function saved(User $user)
    {
        // Users are also saved by logins, password resets and webhooks, which submit none of this
        if(request()->has('line_1')) {
            $user->saveAddress(request());
        }

        if(\Auth::check() && \Auth::user()->isAdmin()) {
            $user->savePermissions(request());

            if(request()->category_id && is_array(request()->category_id)) {
                $user->categories()->sync(array_filter(request()->category_id));
            }
        }

        if($user->all_categories) {
            $user->categories()->detach();
        }
    }

}
