<?php

namespace MrJohnMain\Nina\Models;

use MrJohnMain\Nina\Observers\AgentObserver;
use MrJohnMain\Nina\Observers\IpObserver;
use Stancl\Tenancy\Database\Concerns\BelongsToTenant;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
#[ObservedBy([AgentObserver::class])]
#[ObservedBy([IpObserver::class])]
class LogAccess extends Base
{
    use BelongsToTenant;

    /**
     * Define the table name
     *
     * @var string
     */
    protected $table = 'log_access';

    /*
     * User relationship
     */
    public function user() {
        return $this->belongsTo(User::class)->withTrashed();
    }

    /*
     * Log Access Success
     * @param \MrJohnMain\Nina\Models\User|string $user_or_email User or email
     * @param string $activity Activity
     * @param string [$message=null] Message
     * @return \MrJohnMain\Nina\Models\LogAccess
     */
    public static function logSuccess($user_or_email, $activity, $message = null) {
        return self::log($user_or_email, $activity, $message, true);
    }

    /*
     * Log Access Failure
     * @param \MrJohnMain\Nina\Models\User|string $user_or_email User or email
     * @param string $activity Activity
     * @param string [$message=null] Message
     * @return \MrJohnMain\Nina\Models\LogAccess
     */
    public static function logFailure($user_or_email, $activity, $message = null) {
        return self::log($user_or_email, $activity, $message, false);
    }

    /*
     * Log Access
     * @param \MrJohnMain\Nina\Models\User|string $user_or_email User or email
     * @param string $activity Activity
     * @param string [$message=null] Message
     * @param boolean [$success=true] Success
     * @return \MrJohnMain\Nina\Models\LogAccess
     */
    public static function log($user_or_email, $activity, $message = null, $success = true) {
        if(is_string($user_or_email)) {
            $email = $user_or_email;
            $user = null;
        }
        elseif(is_object($user_or_email)) {
            $user = $user_or_email;
            $email = $user->email;
        }
        else {
            $user = null;
            $email = '';
        }

        return self::create([
            'user_id' => $user ? $user->id : null,
            'email' => $email,
            'ip' => request()->ip(),
            'activity' => $activity,
            'message' => $message,
            'success' => $success
        ]);
    }
}
