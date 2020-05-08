<?php

namespace MrJohnMain\Nina\Models;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class LogCategory extends Base
{
    /*
     * User relationship
     */
    public function user() {
        return $this->belongsTo(User::class)->withTrashed();
    }

    /*
     * Category relationship
     */
    public function category() {
        return $this->belongsTo(Category::class)->withTrashed();
    }

    /*
     * Log Category
     * @param \MrJohnMain\Nina\Models\Category $category Category
     * @return \MrJohnMain\Nina\Models\LogCategory
     */
    public static function log($category) {
        return self::create([
            'user_id' => \Auth::id(),
            'category_id' => $category->id,
            'ip' => request()->ip(),
        ]);
    }
}
