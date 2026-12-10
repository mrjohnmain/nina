<?php

namespace MrJohnMain\Nina\Http\Middleware;

use Closure;
use MrJohnMain\Nina\Models\ImageCache;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Image
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if(!str_contains(request()->url(), 'image')) {
            return $next($request);
        }

        if($cache = ImageCache::findByUrl(request()->url())) {

            if(file_exists($cache->path)) {

                header('Content-Type: image/jpeg');
                header('Content-Length: ' . filesize($cache->path));
                readfile($cache->path);
                exit();
            }
        }

        // Making a new size is expensive, and anyone can ask for one
        if(\RateLimiter::tooManyAttempts('nina-image:' . $request->ip(), config('nina.image.new-sizes-per-minute', 300))) {
            abort(429);
        }

        \RateLimiter::hit('nina-image:' . $request->ip());

        return $next($request);
    }
}