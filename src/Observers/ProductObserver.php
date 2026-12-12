<?php

namespace MrJohnMain\Nina\Observers;

use MrJohnMain\Nina\Models\Product;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class ProductObserver
{
    /**
     * Handle the "saving" event.
     *
     * @param  \MrJohnMain\Nina\Models\Product  $product
     * @return void
     */
    public function saving(Product $product)
    {
        if(!request()->admin && !app()->runningInConsole()) {
            return;
        }

        while(!$product->reference || (!$product->exists && Product::findByReference($product->reference))) {
            $product->reference = substr(md5(mt_rand()), 0, 8);
        }
    }

    /**
     * Handle the "saved" event.
     *
     * @param  \MrJohnMain\Nina\Models\Product  $product
     * @return void
     */
    public function saved(Product $product)
    {
        $product->saveAttributes(request());
        $product->saveOptions(request());
        $product->saveCombinations(request());
        $product->saveRelated(request());
    }
}