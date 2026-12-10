<?php

namespace MrJohnMain\Nina\Http\Middleware;

use Illuminate\Cookie\Middleware\EncryptCookies as Middleware;

class EncryptCookies extends Middleware
{
    public function __construct(\Illuminate\Contracts\Encryption\Encrypter $encrypter)
    {
        parent::__construct($encrypter);

        // Scripts read this one, to know whether cookies have been accepted
        $this->disableFor(config('cookie-consent.cookie_name', 'laravel_cookie_consent'));
    }
}
