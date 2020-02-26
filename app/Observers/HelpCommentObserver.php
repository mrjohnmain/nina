<?php

namespace App\Observers;

use App\HelpComment;

class HelpCommentObserver
{
    /**
     * Handle the design "created" event.
     *
     * @param  \App\HelpComment  $help_comment
     * @return void
     */
    public function created(HelpComment $help_comment)
    {
        if(\Auth::user()->admin)
            $help->user->notify(new \App\Notifications\Help\Comment($help));
        else
            \Helper\User::admin()->notify(new \App\Notifications\Admin\Help\Comment($help));
    }
}