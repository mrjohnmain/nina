<?php namespace App\Trt;

/**
 * @package QuiqCare
 * @author John Main <john@johnmain.co.uk>
 */
trait Ownable {

    /**
     * Trait boot method to add default logic
     */
    public static function bootOwnable()
    {
        /*
         * Automatically set any compliance_framework_id field if not already set
         */
        static::creating(function ($record) {

            if(\Schema::hasColumn($record->getTable(), 'user_id') && !isset($record->user_id)) {
                if (\Auth::check()) {
                    $record->user_id = \Auth::id();
                }
            }
        });
    }

    /*
     * Check if owned by me
     * @return boolean
     */
    public function isMine() {
        return $this->user_id == \Auth::id();
    }

    /*
     * Check if authorised
     * @return boolean
     */
    public function isAuthorised() {
        return \Auth::check() && \Auth::id() == $this->user_id || \Auth::user()->admin;
    }
}
