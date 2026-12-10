<?php

namespace MrJohnMain\Nina\Http\Middleware;

use Closure;

class SecurityHeaders
{
    public function handle($request, Closure $next)
    {
        $response = $next($request);

        foreach(config('nina.security.headers', []) as $header => $value) {
            $response->headers->set($header, $value);
        }

        return $response;
    }
}
