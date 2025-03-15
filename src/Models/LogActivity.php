<?php

namespace MrJohnMain\Nina\Models;

use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Jenssegers\Agent\Agent;
use MrJohnMain\Nina\Observers\AgentObserver;
use MrJohnMain\Nina\Observers\IpObserver;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
#[ObservedBy([AgentObserver::class])]
#[ObservedBy([IpObserver::class])]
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
            'user_id' => \Auth::id(),
            'path' => url()->current()
        ]);
    }
}
