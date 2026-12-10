<?php

namespace MrJohnMain\Nina\Observers;

use MrJohnMain\Nina\Models\Help;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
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
        \MrJohnMain\Nina\Helpers\User::notifiable()?->notify(new \MrJohnMain\Nina\Notifications\Admin\Help($help));
    }
}