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
        if($user->level < 2)
            $user->notifications = false;
    }

    /**
     * Handle the user "saved" event.
     *
     * @param  \MrJohnMain\Nina\Models\User  $user
     * @return void
     */
    public function saved(User $user)
    {
        if($user->all_categories) {
            $user->categories()->detach();
        }
    
        if(request()->category_id && is_array(request()->category_id)) {
            $user->categories()->sync(request()->category_id);
        }
    }

}
