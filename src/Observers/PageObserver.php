<?php

namespace MrJohnMain\Nina\Observers;

use MrJohnMain\Nina\Models\Page;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class PageObserver
{
    /**
     * Handle the "saving" event.
     *
     * @param  \MrJohnMain\Nina\Models\Page  $page
     * @return void
     */
    public function saving(Page $page)
    {
        if(!request()->admin && !app()->runningInConsole()) {
            return;
        }

        while(!$page->reference || (!$page->exists && Page::findByReference($page->reference))) {
            $page->reference = substr(md5(mt_rand()), 0, 8);
        }
    }
}
