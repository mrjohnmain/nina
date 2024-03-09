<?php

namespace MrJohnMain\Nina\Models;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class LogCommand extends Base
{
    /*
     * User relationship
     */
    public function user() {
        return $this->belongsTo(User::class)->withTrashed();
    }

    /*
     * Log Command
     * @param string $command Command
     * @param string $status_code Status Code
     * @param string $response Response
     * @param boolean [$success=true] Success
     * @return \MrJohnMain\Nina\Models\LogCommand
     */
    public static function log($command, $response, $status_code, $success = true) {
        return self::create([
            'user_id' => \Auth::id(),
            'command' => $command,
            'status_code' => $status_code,
            'response' => $response,
            'success' => $success
        ]);
    }
}
