<?php

namespace MrJohnMain\Nina\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    protected $addHttpCookie = true;

    public function getExcludedPaths(): array
    {
        // Stripe cannot send a token, and Cashier checks its signature instead
        return array_merge(parent::getExcludedPaths(), ['stripe/webhook'], config('nina.security.csrf-except', []));
    }
}
