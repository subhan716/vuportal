<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecureConnection
{
    /**
     * Keep production on HTTPS, mark session cookies as HTTPS-only and add security headers.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $isHttps = $request->isSecure() || $request->header('X-Forwarded-Proto') === 'https';

        if (app()->isProduction() && ! $isHttps) {
            return redirect()->secure($request->getRequestUri(), 301);
        }

        if ($isHttps) {
            config(['session.secure' => true]);
        }

        $response = $next($request);

        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Content-Security-Policy', "frame-ancestors 'self'; base-uri 'self'; form-action 'self'; object-src 'none'");

        if ($request->is('admin', 'admin/*')) {
            $response->headers->set('Cache-Control', 'no-store, private');
            $response->headers->set('X-Robots-Tag', 'noindex, nofollow');
        }

        if (app()->isProduction()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=15552000');
        }

        return $response;
    }
}
