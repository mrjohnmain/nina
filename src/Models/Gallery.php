<?php

namespace MrJohnMain\Nina\Models;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Gallery extends Base
{
    use \MrJohnMain\Nina\Traits\Active;
    use \MrJohnMain\Nina\Traits\Ownable;
    use \MrJohnMain\Nina\Traits\Mediable;
    use \MrJohnMain\Nina\Traits\Imageable;
    use \MrJohnMain\Nina\Traits\Orderable;
    use \MrJohnMain\Nina\Traits\Contentable;
    use \MrJohnMain\Nina\Traits\Identifiable;
    use \MrJohnMain\Nina\Traits\Referenceable;
    use \Illuminate\Database\Eloquent\SoftDeletes;

    public $attributes = ['display' => 'mosaic'];

    /**
     * Check if visible
     * @return booelan
     */
    public function getIsVisibleAttribute()
    {
        return $this->active || \Auth::user()->isAuthor();
    }

    /*
     * Media relationship
     */
    public function media() {
        return $this->belongsToMany(Media::class, 'gallery_media')->withPivot(['identifier', 'size']);
    }
}
