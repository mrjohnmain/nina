<?php

namespace App;

class HelpComment extends Base
{
    use Trt\Ownable;
    use Trt\Fileable;
    use Trt\Contentable;
    use \Illuminate\Database\Eloquent\SoftDeletes;

    /*
     * Help relationsip
     */
    public function help() {
        return $this->belongsTo(Help::class);
    }

    /*
     * User relationsip
     */
    public function user() {
        return $this->belongsTo(User::class);
    }
}
