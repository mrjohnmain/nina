<?php

namespace MrJohnMain\Nina\Models;

use Spatie\Feed\Feedable;
use MrJohnMain\Nina\Interfaces\Collatoral;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Article extends Base implements Feedable, Collatoral
{
    use \MrJohnMain\Nina\Traits\Active;
    use \MrJohnMain\Nina\Traits\Ownable;
    use \MrJohnMain\Nina\Traits\Feedable;
    use \MrJohnMain\Nina\Traits\Fileable;
    use \MrJohnMain\Nina\Traits\Viewable;
    use \MrJohnMain\Nina\Traits\Mediable;
    use \MrJohnMain\Nina\Traits\Imageable;
    use \MrJohnMain\Nina\Traits\Collatoral;
    use \MrJohnMain\Nina\Traits\Contentable;
    use \MrJohnMain\Nina\Traits\Purchasable;
    use \MrJohnMain\Nina\Traits\Identifiable;
    use \MrJohnMain\Nina\Traits\Categorisable;
    use \MrJohnMain\Nina\Traits\Parameterable;
    use \MrJohnMain\Nina\Traits\Referenceable;
    use \MrJohnMain\Nina\Traits\Permissionable;
    use \Illuminate\Database\Eloquent\SoftDeletes;

    protected $casts = ['published_at' => 'datetime', 'created_at' => 'datetime', 'updated_at' => 'datetime'];

    /*
     * Category relationship
     */
    public function categories() {
        return $this->belongsToMany(Category::class, 'article_categories');
    }

    /*
     * Media relationship
     */
    public function media() {
        return $this->belongsToMany(Media::class, 'article_media')->withPivot(['identifier', 'size']);
    }

    /*
     * Tag relationship
     */
    public function tags() {
        return $this->belongsToMany(Tag::class, 'article_tags');
    }

    /*
     * Publish Date relationship
     */
    public function publishDates() {
        return $this->belongsToMany(PublishDate::class, 'article_publish_dates');
    }
}
