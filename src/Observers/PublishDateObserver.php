<?php

namespace MrJohnMain\Nina\Observers;

use MrJohnMain\Nina\Models\PublishDate;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class PublishDateObserver
{
    /**
     * Handle the "saved" event.
     *
     * @param  \MrJohnMain\Nina\Models\PublishDate  $publish_date
     * @return void
     */
    public function saved(PublishDate $publish_date)
    {
        \MrJohnMain\Nina\Jobs\Cache\PublishDate::dispatch($publish_date);
    }
}
