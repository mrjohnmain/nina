<?php namespace MrJohnMain\Nina\Models;

use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use MrJohnMain\Nina\Observers\ImageableObserver;
use MrJohnMain\Nina\Observers\IdentifiableObserver;
use MrJohnMain\Nina\Observers\MediaObserver;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
#[ObservedBy([ImageableObserver::class])]
#[ObservedBy([IdentifiableObserver::class])]
#[ObservedBy([MediaObserver::class])]
class Media extends Base {

    use \MrJohnMain\Nina\Traits\Active;
    use \MrJohnMain\Nina\Traits\Editable;
    use \MrJohnMain\Nina\Traits\Imageable;
    use \MrJohnMain\Nina\Traits\Identifiable;
    use \MrJohnMain\Nina\Traits\Referenceable;
    use \Illuminate\Database\Eloquent\SoftDeletes;

    protected $attributes = [
        'active' => true
    ];

    /*
     * Check if visible **compatibility**
     * @return boolean
     */
    public function getIsVisibleAttribute() {
        return $this->active;
    }

    /**
     * Image attribute
     */
    public function getImageAttribute()
    {
        return $this->images()->first();
    }

    /**
     * Create from image
     * @param Image $image Image
     * @return Media
     */
    public static function createFromImage(Image $image)
    {
        $name = pathinfo($image->clean_filename, PATHINFO_FILENAME);

        $media = new self;
        $media->name = $name;
        $media->reference = \Str::kebab($name);

        $i = 1;

        while(!$media->reference || Media::findByReference($media->reference)) {
            $media->reference = \Str::kebab($name) . '-' . $i++;
        }

        $media->save();

        return $media;
    }
}
