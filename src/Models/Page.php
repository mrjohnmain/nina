<?php

namespace MrJohnMain\Nina\Models;

use MrJohnMain\Nina\Interfaces\Collatoral;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Page extends Base implements Collatoral
{
    use \MrJohnMain\Nina\Traits\Active;
    use \MrJohnMain\Nina\Traits\Ownable;
    use \MrJohnMain\Nina\Traits\Mediable;
    use \MrJohnMain\Nina\Traits\Viewable;
    use \MrJohnMain\Nina\Traits\Collatoral;
    use \MrJohnMain\Nina\Traits\Contentable;
    use \MrJohnMain\Nina\Traits\Identifiable;
    use \MrJohnMain\Nina\Traits\Parameterable;
    use \MrJohnMain\Nina\Traits\Referenceable;
    use \MrJohnMain\Nina\Traits\Sequenced;
    use \MrJohnMain\Nina\Traits\Imageable;
    use \Illuminate\Database\Eloquent\SoftDeletes;

    protected $dates = ['published_at', 'created_at', 'updated_at'];

    /*
     * Cache
     */
    public function cache() {
        $this->update(['registered_only' => $this->registered]);
    }

    /*
     * Media relationship
     */
    public function media() {
        return $this->belongsToMany(Media::class, 'page_media')->withPivot(['identifier', 'size']);
    }
}
