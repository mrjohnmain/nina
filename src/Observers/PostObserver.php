<?php

namespace MrJohnMain\Nina\Observers;

use MrJohnMain\Nina\Models\Post;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class PostObserver
{
    /**
     * Handle the "saving" event.
     *
     * @param  \MrJohnMain\Nina\Models\Post  $post
     * @return void
     */
    public function saving(Post $post)
    {
        if(!request()->admin && !app()->runningInConsole()) {
            return;
        }

        if(request()->quick) {
            $post->quick = true;
            $post->active = true;
            $post->published_at = now();
        }
        else {
            $post->quick = false;
        }

        while(!$post->reference || (!$post->exists && Post::findByReference($post->reference))) {
            $post->reference = substr(md5(mt_rand()), 0, 8);
        }
    }
}
