<?php

namespace MrJohnMain\Nina\Observers;

use MrJohnMain\Nina\Models\Product;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class PurchasableObserver
{
    /**
     * Handle the "saved" event.
     *
     * @param  \MrJohnMain\Nina\Models\Base  $record
     * @return void
     */
    public function saved(Product $record)
    {
        $record->savePurchaseUrls(request());
    }
}