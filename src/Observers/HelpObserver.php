<?php

namespace MrJohnMain\Nina\Observers;

use MrJohnMain\Nina\Models\Help;

class HelpObserver
{
    /**
     * Handle the design "created" event.
     *
     * @param  \MrJohnMain\Nina\Models\Help  $help
     * @return void
     */
    public function created(Help $help)
    {
        Helper\User::admin()->notify(new \MrJohnMain\Nina\Notifications\Admin\Help($help));
    }
}