<?php

namespace App\Http\Middleware;

use Closure;

class Component
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string  $component
     * @return mixed
     */
    public function handle($request, Closure $next, $component)
    {
        switch($component) {
            case 'content':
                if (!\App\Library\Component::useContent())
                    return redirect()->route('home');

                break;

            case 'category':
                if (!\App\Library\Component::useCategories())
                    return redirect()->route('home');

                break;

            default:
                if (!\App\Library\Component::use($component))
                    return redirect()->route('home');
                
                break;
        }

        return $next($request);
    }
}