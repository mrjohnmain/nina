<?php

namespace MrJohnMain\Nina\Models;

class LogPost extends Base
{
    /*
     * User relationsip
     */
    public function user() {
        return $this->belongsTo(User::class)->withTrashed();
    }

    /*
     * Post relationsip
     */
    public function post() {
        return $this->belongsTo(Post::class)->withTrashed();
    }

    /*
     * Log Post
     * @param \App\Post $post Post
     * @return \App\LogPost
     */
    public static function log($post) {
        return self::create([
            'user_id' => \Auth::id(),
            'post_id' => $post->id,
            'ip' => request()->ip(),
        ]);
    }
}
