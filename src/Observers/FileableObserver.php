<?php

namespace MrJohnMain\Nina\Observers;

use MrJohnMain\Nina\Models\Base;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class FileableObserver
{
    /**
     * Handle the record "saved" event.
     *
     * @param  \MrJohnMain\Nina\Models\Base  $record
     * @return void
     */
    public function saved(Base $record)
    {
        $record->saveFiles(request());
    }
}
