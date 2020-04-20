<?php

namespace MrJohnMain\Nina\Models;

class LogAccess extends Base
{
    /**
     * Define the table name
     *
     * @var string
     */
    protected $table = 'log_access';

    /*
     * User relationsip
     */
    public function user() {
        return $this->belongsTo(User::class)->withTrashed();
    }

    /*
     * Log Access Success
     * @param \App\User|string $user_or_email User or email
     * @param string $activity Activity
     * @param string [$message=null] Message
     * @return \App\LogAccess
     */
    public static function logSuccess($user_or_email, $activity, $message = null) {
        return self::log($user_or_email, $activity, $message, true);
    }

    /*
     * Log Access Failure
     * @param \App\User|string $user_or_email User or email
     * @param string $activity Activity
     * @param string [$message=null] Message
     * @return \App\LogAccess
     */
    public static function logFailure($user_or_email, $activity, $message = null) {
        return self::log($user_or_email, $activity, $message, false);
    }

    /*
     * Log Access
     * @param \App\User|string $user_or_email User or email
     * @param string $activity Activity
     * @param string [$message=null] Message
     * @param boolean [$success=true] Success
     * @return \App\LogAccess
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
