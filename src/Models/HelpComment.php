<?php

namespace MrJohnMain\Nina\Models;

class HelpComment extends Base
{
    use Trt\File;
    use Trt\Ownable;
    use Trt\Contentable;
    use \Illuminate\Database\Eloquent\SoftDeletes;

    /*
     * Help relationsip
     */
    public function help() {
        return $this->belongsTo(Help::class);
    }
}
