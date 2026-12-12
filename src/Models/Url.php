<?php

namespace MrJohnMain\Nina\Models;

use Jenssegers\Agent\Agent;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Url extends Base {

    use \MrJohnMain\Nina\Traits\Editable;

    /**
     * A code is made for anything created without one
     */
    protected static function booted()
    {
        static::creating(function($url) {
            $url->code = $url->code ?: self::generateCode();
        });
    }

    /**
     * Codes are stored in capitals, and found in any case
     * @param string|null $value Code
     */
    public function setCodeAttribute($value) {
        $this->attributes['code'] = $value === null ? null : strtoupper($value);
    }

    /**
     * Parent relationship
     */
    public function parent()
    {
        return $this->morphTo();
    }

    /**
     * URL Log relationship
     */
    public function logs() {
        return $this->hasMany(LogUrl::class);
    }

    /**
     * Full URL
     * @return string
     */
    public function getFullUrlAttribute() {
        return route('url.show', $this->code);
    }
    
    /*
     * Generate code
     * @param string $code Code
     * @return \MrJohnMain\Nina\Models\Url
     */
    public static function findByCode($code) {
        return self::where('code', strtoupper($code))->first();

    }

    /*
     * Generate code
     * @return string
     */
    public static function generateCode() {
        $code = \MrJohnMain\Nina\Library\Util::randomString(6);

        if(self::findByCode($code)) {
            return self::generateCode();
        }

        return $code;
    }

    /*
     * Log Url usage
     * @return \MrJohnMain\Nina\Models\LogUrl
     */
    public function log() {
        $agent = new Agent();

        if(!\MrJohnMain\Nina\Library\Component::use('log') || $agent->isRobot())
            return false;

        return LogUrl::create([
            'user_id' => \Auth::id(),
            'url_id' => $this->id,
            'ip' => request()->ip(),
        ]);
    }
}
