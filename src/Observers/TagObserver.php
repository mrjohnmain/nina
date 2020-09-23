<?php

namespace MrJohnMain\Nina\Observers;

use MrJohnMain\Nina\Models\Tag;
use MrJohnMain\Nina\Models\Base;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class TagObserver
{
    /**
     * Handle the "saving" event.
     *
     * @param  \MrJohnMain\Nina\Models\Tag  $tag
     * @return void
     */
    public function saving(Tag $tag)
    {
        $tag->reference = \Str::kebab($tag->name);
    }
    /**
     * Handle the "saved" event.
     *
     * @param  \MrJohnMain\Nina\Models\Tag  $tag
     * @return void
     */
    public function saved(Tag $tag)
    {
        \MrJohnMain\Nina\Jobs\Cache\Tag::dispatch($tag);
    }
}
