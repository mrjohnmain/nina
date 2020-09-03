<?php

namespace MrJohnMain\Nina\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Author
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
        if(\Auth::user()->isStandard()) {
            return redirect()->route('home');
        }

        return $next($request->merge(['admin' => true]));
    }
}
