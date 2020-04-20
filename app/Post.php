<?php

namespace App;

class Post extends Base
{
    use \App\Trt\Active;
    use \App\Trt\TempID;
    use \App\Trt\Ownable;
    use \App\Trt\Contentable;
    use \App\Trt\Imageable;
    use \Illuminate\Database\Eloquent\SoftDeletes;

    protected $dates = ['published_at', 'created_at', 'updated_at'];

    /*
     * Category relationsip
     */
    public function categories() {
        return $this->belongsToMany(Category::class, 'post_categories');
    }
}
