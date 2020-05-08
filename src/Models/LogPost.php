<?php

namespace MrJohnMain\Nina\Models;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class LogPost extends Base
{
    /*
     * User relationship
     */
    public function user() {
        return $this->belongsTo(User::class)->withTrashed();
    }

    /*
     * Post relationship
     */
    public function post() {
        return $this->belongsTo(Post::class)->withTrashed();
    }

    /*
     * Log Post
     * @param \MrJohnMain\Nina\Models\Post $post Post
     * @return \MrJohnMain\Nina\Models\LogPost
     */
    public static function log($post) {
        return self::create([
            'user_id' => \Auth::id(),
            'post_id' => $post->id,
            'ip' => request()->ip(),
        ]);
    }
}
