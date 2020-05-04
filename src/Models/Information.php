<?php

namespace MrJohnMain\Nina\Models;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Information extends Base
{
    use \Illuminate\Database\Eloquent\SoftDeletes;

    /**
     * Define the table name
     *
     * @var string
     */
    protected $table = 'information';

    /*
     * Get from reference
     * @param string $reference Reference
     * @return \MrJohnMain\Nina\Models\Text
     */
    public static function fromReference($reference) {
        return self::where('reference', $reference)->first();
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
