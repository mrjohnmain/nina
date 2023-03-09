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
        if($text = self::where('reference', $reference)->where('active', true)->first())
            return $text->name;

        return '';
    }

    /*
     * Get text from reference
     * @param string $reference Reference
     * @return string
     */
    public static function textFromReference($reference) {
        if($text = self::where('reference', $reference)->where('active', true)->first())
            return $text->content;

        return '';
    }
}
