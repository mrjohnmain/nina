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
     * Constructor sets fillable to all columns
     * @param array [$attributes=[]] Attributes
     */
    public function __construct(array $attributes = []) {
        $this->fillable = \MrJohnMain\Nina\Library\Table::columns($this);

        $id_index = array_search('id', $this->fillable);
        unset($this->fillable[$id_index]); //ID will never be fillable

        parent::__construct($attributes);
    }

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
        if($value)
            return $value;

        return \Str::kebab(class_basename(get_called_class()));
    }

    /**
     * Get the type string
     * @return string
     */
    public function getClassNameAttribute($value) {
        if($value)
            return $value;

        return class_basename(get_called_class());
    }
}
