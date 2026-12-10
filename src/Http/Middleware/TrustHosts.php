<?php

namespace MrJohnMain\Nina\Http\Middleware;

use Illuminate\Http\Middleware\TrustHosts as Middleware;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class TrustHosts extends Middleware
{
    /**
     * The site's own domain and subdomains, and any others it has listed
     *
     * @return array<int, string|null>
     */
    public function hosts(): array
    {
        return array_values(array_filter([
            $this->allSubdomainsOfApplicationUrl(),
            ...config('nina.security.trusted-hosts', []),
        ]));
    }
}
