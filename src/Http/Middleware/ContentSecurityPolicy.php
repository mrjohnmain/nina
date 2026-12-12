<?php

namespace MrJohnMain\Nina\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Vite;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class ContentSecurityPolicy
{
    /**
     * Block scripts that NINA did not put on the page, which limits the damage of any XSS
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        $mode = config('nina.security.csp', 'off');

        if($mode === 'off') {
            return $next($request);
        }

        $nonce = Vite::useCspNonce();
        $response = $next($request);

        $header = $mode === 'enforce' ? 'Content-Security-Policy' : 'Content-Security-Policy-Report-Only';
        $response->headers->set($header, $this->policy($nonce));

        return $response;
    }

    /**
     * Styles stay open because TinyMCE, Bootstrap and many views set them inline, and
     * they cannot run code. Images and frames allow any HTTPS host for rich text.
     * @param string $nonce Nonce
     * @return string
     */
    protected function policy($nonce) {
        $directives = array_merge_recursive([
            'default-src' => ["'self'"],
            'script-src' => ["'self'", "'nonce-" . $nonce . "'", 'https://www.google.com', 'https://www.gstatic.com', 'https://www.googletagmanager.com'],
            'style-src' => ["'self'", "'unsafe-inline'", 'https://fonts.googleapis.com'],
            'font-src' => ["'self'", 'data:', 'https://fonts.gstatic.com'],
            'img-src' => ["'self'", 'data:', 'https:'],
            'frame-src' => ["'self'", 'https:'],
            'connect-src' => ["'self'", 'https://www.google-analytics.com'],
            'object-src' => ["'none'"],
            'base-uri' => ["'self'"],
            'form-action' => ["'self'"],
        ], config('nina.security.csp-additions', []));

        return collect($directives)->map(fn($values, $directive) => $directive . ' ' . implode(' ', $values))->implode('; ');
    }
}
