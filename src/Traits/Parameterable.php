<?php

namespace MrJohnMain\Nina\Traits;

use MrJohnMain\Nina\Models\Parameter;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
trait Parameterable
{
    /**
     * Override boot method to add default logic
     */
    public static function bootParameterable()
    {
        /**
         * Handle the record "saved" event.
         */
        static::saved(function ($record)
        {
            // Parameters hold admin settings such as limits, on models that others can save
            if(\Auth::check() && \Auth::user()->isAdmin()) {
                $record->saveParameters(request());
            }
        });
    }

    /**
     * Module parameter relationship
     */
    public function parameters()
    {
        return $this->morphMany(Parameter::class, 'parent');
    }

    /**
     * Get Parameter
     * @param string $key Key
     * @return \App\Model\Parameter
     */
    public function getParameter($key)
    {
        return $this->parameters()->where('key', $key)->first() ?: new Parameter(['key' => $key]);
    }

    /**
     * Get parameter value
     * @param string $key Key
     * @return string
     */
    public function getParameterValue($key)
    {
        return $this->getParameter($key)->value;
    }

    /**
     * Parameters
     * @return array
     */
    public function allParameters() {
        return \MrJohnMain\Nina\Library\Parameter::forParent($this);
    }

    /**
     * Set Parameter
     * @param string $key Key
     * @param mixed $value Value
     * @return \MrJohnMain\Nina\Models\Parameter
     */
    public function setParameter($key, $value)
    {
        return $this->parameters()->updateOrCreate(['key' => $key], ['value' => $value]);
    }

    /*
     * Save the fields that a form has sent
     * @param \Request $request Request
     */
    public function saveParameters($request) {

        if($request->parameters && is_array($request->parameters)) {
            foreach($request->parameters as $key => $value) {
                $this->setParameter($key, $value);
            }
        }
    }
}
