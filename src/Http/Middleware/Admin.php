<?php

namespace MrJohnMain\Nina\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class Admin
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
        if(!\Auth::user()->admin) {
            return redirect()->route('home');
        }

        return $next($request);
    }
}
