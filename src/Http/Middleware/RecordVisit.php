<?php

namespace MrJohnMain\Nina\Http\Middleware;

use Closure;
use MrJohnMain\Nina\Library\Visits;

/**
 * For every request rather than only NINA's routes, so that a site's own pages, and addresses that do
 * not exist, are counted.
 *
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class RecordVisit
{
    public function handle($request, Closure $next)
    {
        return $next($request);
    }

    /** Once the page has been sent, so that nobody waits for it, or sees it fail */
    public function terminate($request, $response)
    {
        rescue(fn() => Visits::record($request, $response));
    }
}
