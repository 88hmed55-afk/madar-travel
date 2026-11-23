<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * ForceHttps — redirects plain-HTTP requests to HTTPS in production
 * and injects security headers on every response.
 *
 * Activate in production by setting FORCE_HTTPS=true in .env.
 * In local development (APP_ENV=local) it only adds security headers
 * without forcing a redirect so artisan serve keeps working.
 */
final class ForceHttps
{
    public function handle(Request $request, Closure $next): Response
    {
        // Force HTTPS redirect only when explicitly enabled
        if (config('madar.force_https') && ! $request->isSecure()) {
            return redirect()->secure($request->getRequestUri(), 301);
        }

        /** @var Response $response */
        $response = $next($request);

        // Security headers — applied regardless of HTTPS to harden responses
        $isProduction = app()->environment('production');

        // HTTP Strict Transport Security (HSTS) — only over real HTTPS
        if ($request->isSecure() || config('madar.force_https')) {
            $response->headers->set(
                'Strict-Transport-Security',
                'max-age=31536000; includeSubDomains; preload'
            );
        }

        // Prevent browsers from MIME-sniffing
        $response->headers->set('X-Content-Type-Options', 'nosniff');

        // Block clickjacking
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');

        // Referrer policy — leak as little as possible cross-origin
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');

        // Permissions policy — disable unused browser features
        $response->headers->set(
            'Permissions-Policy',
            'camera=(), microphone=(), geolocation=(), payment=()'
        );

        // Content-Security-Policy — restrict resource origins
        // Relaxed enough for Vite HMR in development, tighter in production.
        if ($isProduction) {
            $response->headers->set(
                'Content-Security-Policy',
                "default-src 'self'; " .
                "script-src 'self' 'unsafe-inline'; " .   // Alpine.js needs inline
                "style-src 'self' 'unsafe-inline'; " .    // Tailwind purged styles
                "img-src 'self' data: https:; " .
                "font-src 'self' data:; " .
                "connect-src 'self'; " .
                "frame-ancestors 'none';"
            );
        }

        // Remove headers that reveal server internals
        $response->headers->remove('X-Powered-By');
        $response->headers->remove('Server');

        return $response;
    }
}
