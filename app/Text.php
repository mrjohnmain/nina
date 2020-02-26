<?php

namespace App;

class Text extends Base
{
    use \Illuminate\Database\Eloquent\SoftDeletes;

    /**
     * Define the table name
     *
     * @var string
     */
    protected $table = 'text';

    /*
     * User relationsip
     */
    public function user() {
        return $this->belongsTo(User::class);
    }

    /*
     * Get name via config
     * @return string
     */
    public function getNameAttribute() {
        return config('app.site-text.' . $this->reference) ?: 'N/A';
    }

    /*
     * Get from reference
     * @param string $reference Reference
     * @return \App\Text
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
