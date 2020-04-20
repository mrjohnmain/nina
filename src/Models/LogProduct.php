<?php

namespace MrJohnMain\Nina\Models;

class LogProduct extends Base
{
    /*
     * User relationsip
     */
    public function user() {
        return $this->belongsTo(User::class)->withTrashed();
    }

    /*
     * Product relationsip
     */
    public function product() {
        return $this->belongsTo(Product::class)->withTrashed();
    }

    /*
     * Log Product
     * @param \App\Product $product Product
     * @return \App\LogExport
     */
    public static function log($product) {
        return self::create([
            'user_id' => \Auth::id(),
            'product_id' => $product->id,
            'ip' => request()->ip(),
        ]);
    }
}
