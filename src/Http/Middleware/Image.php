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

        // Only while it can still be seen, as its record may have been hidden since it was cached
        $cache = ImageCache::findByUrl(request()->url());

        if($cache && $cache->image?->is_visible && file_exists($cache->path)) {
            return response()->file($cache->path, ['Content-Type' => 'image/jpeg']);
        }

        // Making a new size is expensive, and anyone can ask for one
        if(\RateLimiter::tooManyAttempts('nina-image:' . $request->ip(), config('nina.image.new-sizes-per-minute', 300))) {
            abort(429);
        }

        \RateLimiter::hit('nina-image:' . $request->ip());

        return $next($request);
    }
}