<?php namespace App\Model;

use Jenssegers\Agent\Agent;
use Stancl\Tenancy\Database\Concerns\BelongsToTenant;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Url extends Base {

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
        return url('/url/' . $this->code);
    }
    
    /*
     * Generate code
     * @param string $code Code
     * @return \App\Model\Url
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

        if($agent->isRobot())
            return false;

        return LogUrl::create([
            'user_id' => \Auth::id(),
            'url_id' => $this->id,
            'ip' => request()->ip(),
        ]);
    }
}
