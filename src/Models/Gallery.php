<?php

namespace MrJohnMain\Nina\Models;

use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use MrJohnMain\Nina\Observers\ImageableObserver;
use MrJohnMain\Nina\Observers\IdentifiableObserver;
use MrJohnMain\Nina\Observers\GalleryObserver;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
#[ObservedBy([ImageableObserver::class])]
#[ObservedBy([IdentifiableObserver::class])]
#[ObservedBy([GalleryObserver::class])]
class Gallery extends Base
{
    use \MrJohnMain\Nina\Traits\Parameterable;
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
}
