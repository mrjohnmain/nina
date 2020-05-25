<?php

namespace MrJohnMain\Nina\Models;

use Jenssegers\Agent\Agent;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class LogActivity extends Base
{
    /**
     * Define the table name
     *
     * @var string
     */
    protected $table = 'log_activity';

    /*
     * User relationship
     */
    public function user() {
        return $this->belongsTo(User::class)->withTrashed();
    }

    /*
     * Log Activity
     * @return \MrJohnMain\Nina\Models\LogActivity
     */
    public static function log() {
        $agent = new Agent();

        if($agent->isRobot())
            return false;

        return self::create([
            'user_id' => \Auth::check() ? \Auth::user()->id : null,
            'path' => url()->current()
        ]);
    }
}
