<?php

namespace MrJohnMain\Nina\Observers;

use MrJohnMain\Nina\Models\Base;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class RichTextObserver
{
    /**
     * Handle the order "saving" event.
     *
     * @param  \MrJohnMain\Nina\Models\Base  $record
     * @return void
     */
    public function saving(Base $record)
    {
        $record->content = preg_replace('/^\<p\>(.*)\<\/p\>$/', '$1', $record->content);
    }
}
