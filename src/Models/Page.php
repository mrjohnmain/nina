<?php

namespace MrJohnMain\Nina\Models;

use MrJohnMain\Nina\Interfaces\Collatoral;
use MrJohnMain\Nina\Observers\MediableObserver;
use MrJohnMain\Nina\Observers\CategorisableObserver;
use MrJohnMain\Nina\Observers\TaggableObserver;
use MrJohnMain\Nina\Observers\CollatoralObserver;
use MrJohnMain\Nina\Observers\ImageableObserver;
use MrJohnMain\Nina\Observers\IdentifiableObserver;
use MrJohnMain\Nina\Observers\PageObserver;
use Stancl\Tenancy\Database\Concerns\BelongsToTenant;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
#[ObservedBy([MediableObserver::class])]
#[ObservedBy([CategorisableObserver::class])]
#[ObservedBy([TaggableObserver::class])]
#[ObservedBy([CollatoralObserver::class])]
#[ObservedBy([ImageableObserver::class])]
#[ObservedBy([IdentifiableObserver::class])]
#[ObservedBy([PageObserver::class])]
class Page extends Base implements Collatoral
{
    use BelongsToTenant;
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

    protected $casts = ['published_at' => 'datetime', 'created_at' => 'datetime', 'updated_at' => 'datetime'];

    /*
     * Cache
     */
    public function cache() {
        $this->update(['registered_only' => $this->registered]);
    }
}
