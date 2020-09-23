<?php

namespace MrJohnMain\Nina\Traits;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
trait Collatoral {

    /**
     * Scope a query to only include visible records.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeVisible($query)
    {
        if(\Auth::check())
            return $query->live();

        return $query->unregistered(); 
    }

    /**
     * Scope a query to only include live registered records.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeRegistered($query)
    {
        return $query->live()->where($this->getTable() . '.registered', true); 
    }

    /**
     * Scope a query to only include live unregistered records.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeUnregistered($query)
    {
        return $query->live()->where($this->getTable() . '.registered', false); 
    }

    /**
     * Scope a query to only include live records.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeLive($query)
    {
        if(in_array($this->type, ['article', 'post']))
            return $query->active()->where($this->getTable() . '.published_at', '<=', now());

        return $query->active();
    }

    /**
     * Scope a query to only include not live records.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeNotLive($query)
    {
        if(in_array($this->type, ['article', 'post'])) {

            return $query->where(function($where) {
                        return $where->where($this->getTable() . '.published_at', '>', now())
                                        ->orWhere($this->getTable() . '.active', false);
                    });
        }

        return $query->inactive();

    }

    /**
     * Check if live
     * @return booelan
     */
    public function getLiveAttribute()
    {
        if(in_array($this->type, ['article', 'post']))
            return $this->active && $this->published_at->lte(now());

        return $this->active;
    }

    /**
     * Check if visible
     * @return booelan
     */
    public function getVisibleAttribute()
    {
        return $this->isLive() && !$this->registered;
    }

    /*
     * Check if authorised
     * @return boolean
     */
    public function getAuthorisedAttribute() {
        return $this->visible || (\Auth::check() && (\Auth::id() == $this->user_id || \Auth::user()->isAdmin()));
    }
}
