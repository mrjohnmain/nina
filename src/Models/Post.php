<?php

namespace MrJohnMain\Nina\Models;

use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use MrJohnMain\Nina\Interfaces\Collateral;
use MrJohnMain\Nina\Observers\MediableObserver;
use MrJohnMain\Nina\Observers\CategorisableObserver;
use MrJohnMain\Nina\Observers\TaggableObserver;
use MrJohnMain\Nina\Observers\CollateralObserver;
use MrJohnMain\Nina\Observers\ImageableObserver;
use MrJohnMain\Nina\Observers\IdentifiableObserver;
use MrJohnMain\Nina\Observers\PostObserver;
use Spatie\Feed\Feedable;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
#[ObservedBy([MediableObserver::class])]
#[ObservedBy([CategorisableObserver::class])]
#[ObservedBy([TaggableObserver::class])]
#[ObservedBy([CollateralObserver::class])]
#[ObservedBy([ImageableObserver::class])]
#[ObservedBy([IdentifiableObserver::class])]
#[ObservedBy([PostObserver::class])]
class Post extends Base implements Feedable, Collateral
{
    use \MrJohnMain\Nina\Traits\Active;
    use \MrJohnMain\Nina\Traits\Ownable;
    use \MrJohnMain\Nina\Traits\Feedable;
    use \MrJohnMain\Nina\Traits\Viewable;
    use \MrJohnMain\Nina\Traits\Mediable;
    use \MrJohnMain\Nina\Traits\Imageable;
    use \MrJohnMain\Nina\Traits\Collateral;
    use \MrJohnMain\Nina\Traits\Contentable;
    use \MrJohnMain\Nina\Traits\Identifiable;
    use \MrJohnMain\Nina\Traits\Categorisable;
    use \MrJohnMain\Nina\Traits\Parameterable;
    use \MrJohnMain\Nina\Traits\Referenceable;
    use \Illuminate\Database\Eloquent\SoftDeletes;

    protected $casts = ['published_at' => 'datetime', 'created_at' => 'datetime', 'updated_at' => 'datetime'];

    /*
     * Category relationship
     */
    public function categories() {
        return $this->belongsToMany(Category::class, 'post_categories');
    }

    /*
     * Tag relationship
     */
    public function tags() {
        return $this->belongsToMany(Tag::class, 'post_tags');
    }

    /*
     * Publish Date relationship
     */
    public function publishDates() {
        return $this->belongsToMany(PublishDate::class, 'post_publish_dates');
    }

    /*
     * Video relationship
     */
    public function videos() {
        return $this->hasMany(Video::class);
    }
}
