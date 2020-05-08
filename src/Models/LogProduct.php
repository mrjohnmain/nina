<?php

namespace MrJohnMain\Nina\Models;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class LogProduct extends Base
{
    /*
     * User relationship
     */
    public function user() {
        return $this->belongsTo(User::class)->withTrashed();
    }

    /*
     * Product relationship
     */
    public function product() {
        return $this->belongsTo(Product::class)->withTrashed();
    }

    /*
     * Log Product
     * @param \MrJohnMain\Nina\Models\Product $product Product
     * @return \MrJohnMain\Nina\Models\LogExport
     */
    public static function log($product) {
        return self::create([
            'user_id' => \Auth::id(),
            'product_id' => $product->id,
            'ip' => request()->ip(),
        ]);
    }
}
