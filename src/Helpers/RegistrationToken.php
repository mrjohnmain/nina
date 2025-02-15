<?php

namespace MrJohnMain\Nina\Helpers;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class RegistrationToken
{
    /*
     * Generate code
     * @return string
     */
    public static function generateCode() {
        $code = self::randomString();

        if(\MrJohnMain\Nina\Models\RegistrationToken::where('code', $code)->count())
            return self::generateCode();

        return $code;
    }

    /*
     * Generate random string
     * @param integer [$length=8] Length
     * @return string
     */
    public static function randomString($length = 8) {
        $keyspace = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';

        $pieces = [];
        $max = mb_strlen($keyspace, '8bit') - 1;

        for ($i = 0; $i < $length; ++$i) {
            $pieces[] = $keyspace[random_int(0, $max)];
        }

        return implode('', $pieces);
    }
}
