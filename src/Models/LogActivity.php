<?php

namespace MrJohnMain\Nina\Models;

use Jenssegers\Agent\Agent;
use MrJohnMain\Nina\Observers\AgentObserver;
use MrJohnMain\Nina\Observers\IpObserver;
use Stancl\Tenancy\Database\Concerns\BelongsToTenant;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
#[ObservedBy([AgentObserver::class])]
#[ObservedBy([IpObserver::class])]
class LogActivity extends Base
{
    use BelongsToTenant;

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
