<?php

namespace MrJohnMain\Nina\Models;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Text extends Base
{
    use \MrJohnMain\Nina\Traits\Ownable;
    use \MrJohnMain\Nina\Traits\Contentable;
    use \MrJohnMain\Nina\Traits\Referenceable;
    use \Illuminate\Database\Eloquent\SoftDeletes;

    /**
     * Define the table name
     *
     * @var string
     */
    protected $table = 'text';

    /*
     * Get title from reference
     * @param string $reference Reference
     * @return string
     */
    public static function titleFromReference($reference) {
        return self::activeByReference()->get($reference)?->name ?? '';
    }

    /*
     * Get text from reference
     * @param string $reference Reference
     * @return string
     */
    public static function textFromReference($reference) {
        return self::activeByReference()->get($reference)?->content ?? '';
    }

    /*
     * Pages show many of these, so load them together, once a request
     * @return \Illuminate\Support\Collection
     */
    protected static function activeByReference() {
        return once(fn() => self::where('active', true)->get()->keyBy('reference'));
    }
}
