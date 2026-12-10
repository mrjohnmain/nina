<?php

namespace MrJohnMain\Nina\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class View
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  integer  $admin_level
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        view()->share('user', \Auth::user() ?: \MrJohnMain\Nina\Helpers\User::newModel());

        return $next($request);
    }
}
