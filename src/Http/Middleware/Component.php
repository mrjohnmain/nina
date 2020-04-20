<?php

namespace MrJohnMain\Nina\Http\Middleware;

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
                if (!\MrJohnMain\Nina\Library\Component::useContent())
                    return redirect()->route('home');

                break;

            case 'category':
                if (!\MrJohnMain\Nina\Library\Component::useCategories())
                    return redirect()->route('home');

                break;

            default:
                if (!\MrJohnMain\Nina\Library\Component::use($component))
                    return redirect()->route('home');
                
                break;
        }

        return $next($request);
    }
}