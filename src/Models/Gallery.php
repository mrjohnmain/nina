<?php

namespace MrJohnMain\Nina\Models;

use MrJohnMain\Nina\Observers\ImageableObserver;
use MrJohnMain\Nina\Observers\IdentifiableObserver;
use MrJohnMain\Nina\Observers\GalleryObserver;
use Stancl\Tenancy\Database\Concerns\BelongsToTenant;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
#[ObservedBy([ImageableObserver::class])]
#[ObservedBy([IdentifiableObserver::class])]
#[ObservedBy([GalleryObserver::class])]
class Gallery extends Base
{
    use BelongsToTenant;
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
