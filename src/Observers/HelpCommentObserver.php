<?php

namespace MrJohnMain\Nina\Observers;

use MrJohnMain\Nina\Models\HelpComment;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class HelpCommentObserver
{
    /**
     * Handle the design "created" event.
     *
     * @param  \MrJohnMain\Nina\Models\HelpComment  $help_comment
     * @return void
     */
    public function created(HelpComment $help_comment)
    {
        if(\Auth::user()->isAdmin())
            $help->user->notify(new \MrJohnMain\Nina\Notifications\Help\Comment($help));
        else
            \Helper\User::notifiable()->notify(new \MrJohnMain\Nina\Notifications\Admin\Help\Comment($help));
    }
}