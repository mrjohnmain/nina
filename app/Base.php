<?php namespace App;

/**
 * @package QuiqCare
 * @author John Main <john@johnmain.co.uk>
 */
abstract class Base extends \Eloquent {

    /**
     * The attributes that aren't mass assignable.
     *
     * @var array
     */
    protected $guarded = ['id'];

    /**
     * Constructor sets fillable to all columns
     * @param array [$attributes=[]] Attributes
     */
    public function __construct(array $attributes = []) {
        $this->fillable = \App\Library\Table::columns($this);
        unset($this->fillable[0]); //ID will never be fillable
        parent::__construct($attributes);
    }

    /**
     * Override boot method to add default logic
     */
    public static function boot()
    {
        parent::boot();

        /*
         * Automatically set any compliance_framework_id field if not already set
         */
        static::creating(function ($record) {

            if(\Schema::hasColumn($record->getTable(), 'user_id') && !isset($record->user_id)) {
                if (\Auth::check()) {
                    $record->user_id = \Auth::user()->id;
                }
            }

            if(\Schema::hasColumn($record->getTable(), 'sequence') && !$record->sequence) {
                $class = get_class($record);
                $record->sequence = $class::max('sequence') + 1;
            }
        });
    }

    /**
     * Image relationship
     */
    public function images()
    {
        return $this->morphMany(\App\Image::class, 'imageable');
    }

    /*
     * Check if owned by me
     * @return boolean
     */
    public function isMine() {
        return $this->user_id == \Auth::id();
    }
}
