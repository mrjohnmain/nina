<?php

namespace MrJohnMain\Nina\Models;

/**
 * @package NINA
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
     * URL relationship
     */
    public function urls()
    {
        return $this->morphMany(Url::class, 'parent');
    }

    /**
     * Get the type string
     * @return string
     */
    public function getTypeAttribute($value) {
        if($value) {
            return $value;
        }

        return \Str::kebab(class_basename(get_called_class()));
    }

    /**
     * Get the type string
     * @return string
     */
    public function getClassNameAttribute($value) {
        if($value) {
            return $value;
        }

        return class_basename(get_called_class());
    }

    /**
     * Parsed created date
     * @return string
     */
    public function getCreatedAtFormattedAttribute($value) {
        return $this->created_at->format('d/m/Y H:i');
    }

    /**
     * Parsed updated date
     * @return string
     */
    public function getUpdatedAtFormattedAttribute($value) {
        return $this->updated_at->format('d/m/Y H:i');
    }

    /**
     * Parsed created date
     * @return string
     */
    public function getCreatedAtDateFormattedAttribute($value) {
        return $this->created_at->format('d/m/Y');
    }

    /**
     * Parsed updated date
     * @return string
     */
    public function getUpdatedAtDateFormattedAttribute($value) {
        return $this->updated_at->format('d/m/Y');
    }
}
