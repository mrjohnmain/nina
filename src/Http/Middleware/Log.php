<?php

namespace MrJohnMain\Nina\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use MrJohnMain\Nina\Models\LogActivity;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Log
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
        if(\MrJohnMain\Nina\Library\Component::use('log')) {
            LogActivity::log();
        }

        return $next($request);
    }
}
