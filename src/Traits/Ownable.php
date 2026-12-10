<?php

namespace MrJohnMain\Nina\Traits;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
trait Ownable {

    /**
     * Trait boot method to add default logic
     */
    public static function bootOwnable()
    {
        /*
         * Automatically set user_id field
         */
        static::creating(function ($record) {

            if(\MrJohnMain\Nina\Library\Table::hasColumn($record, 'user_id') && !isset($record->user_id)) {
                if (\Auth::check()) {
                    $record->user_id = \Auth::id();
                }
            }
        });
    }

    /*
     * User relationship
     */
    public function user() {
        return $this->belongsTo(\MrJohnMain\Nina\Helpers\User::model());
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
        return \Auth::check() && (\Auth::id() == $this->user_id || \Auth::user()->isAdmin());
    }

    /**
     * Check if can edit
     * @return boolean
     */
    public function getCanEditAttribute() {
        return $this->isAuthorised();
    }

    /**
     * Check if can delete
     * @return boolean
     */
    public function getCanDeleteAttribute() {
        return \Auth::check() && (\Auth::id() == $this->user_id || \Auth::user()->isSuper());
    }

    /**
     * Check if can preview
     * @return boolean
     */
    public function getCanPreviewAttribute() {
        return $this->can_edit;
    }
}