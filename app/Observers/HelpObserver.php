<?php

namespace App\Observers;

use App\Help;

class HelpObserver
{
    /**
     * Handle the design "created" event.
     *
     * @param  \App\Help  $help
     * @return void
     */
    public function created(Help $help)
    {
        Helper\User::admin()->notify(new \App\Notifications\Admin\Help($help));
    }
}