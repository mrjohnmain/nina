<?php

namespace MrJohnMain\Nina\Models;

class HelpComment extends Base
{
    use \MrJohnMain\Nina\Traits\File;
    use \MrJohnMain\Nina\Traits\Ownable;
    use \MrJohnMain\Nina\Traits\Contentable;
    use \Illuminate\Database\Eloquent\SoftDeletes;

    /*
     * Help relationsip
     */
    public function help() {
        return $this->belongsTo(Help::class);
    }
}
