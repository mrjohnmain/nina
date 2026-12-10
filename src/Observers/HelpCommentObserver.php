<?php

namespace MrJohnMain\Nina\Observers;

use MrJohnMain\Nina\Helpers\User;
use MrJohnMain\Nina\Models\HelpComment;
use MrJohnMain\Nina\Notifications\Help\Comment;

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
        $help = $help_comment->help;

        if(\Auth::user()->isAdmin()) {
            $help->user->notify(new Comment($help));
        }
        else {
            User::notifiable()?->notify(new Comment($help));
        }
    }
}