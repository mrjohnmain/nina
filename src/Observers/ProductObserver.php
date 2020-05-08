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
        while(!$product->reference || Product::findByReference($product->reference)) {
            $product->reference = substr(md5(mt_rand()), 0, 8);
        }
    }

    /**
     * Handle the product "created" event.
     *
     * @param  \MrJohnMain\Nina\Models\Product  $product
     * @return void
     */
    public function saved(Product $product)
    {
    }

    /**
     * Handle the product "updated" event.
     *
     * @param  \MrJohnMain\Nina\Models\Product  $product
     * @return void
     */
    public function updated(Product $product)
    {
        
    }

    /**
     * Handle the product "deleted" event.
     *
     * @param  \MrJohnMain\Nina\Models\Product  $product
     * @return void
     */
    public function deleted(Product $product)
    {
        //
    }

    /**
     * Handle the product "restored" event.
     *
     * @param  \MrJohnMain\Nina\Models\Product  $product
     * @return void
     */
    public function restored(Product $product)
    {
        //
    }

    /**
     * Handle the product "force deleted" event.
     *
     * @param  \MrJohnMain\Nina\Models\Product  $product
     * @return void
     */
    public function forceDeleted(Product $product)
    {
        //
    }
}
