<?php

namespace App;

class Article extends Base
{
    use \App\Trt\Active;
    use \App\Trt\TempID;
    use \App\Trt\Ownable;
    use \App\Trt\Contentable;
    use \App\Trt\Imageable;
    use \App\Trt\Fileable;
    use \Illuminate\Database\Eloquent\SoftDeletes;

    protected $dates = ['published_at', 'created_at', 'updated_at'];

    /*
     * Category relationsip
     */
    public function categories() {
        return $this->belongsToMany(Category::class, 'article_categories');
    }
}
