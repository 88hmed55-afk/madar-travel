<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * OptimizeAssets — adds aggressive browser-cache headers to static assets
 * served through the application (Vite-built CSS/JS, public images, fonts).
 *
 * This provides CDN-like behaviour locally and is ready to sit behind a real
 * CDN (Cloudflare, BunnyCDN, etc.) in production — the Cache-Control and
 * Vary headers are correct for CDN edge caching.
 *
 * Lazy-loading and WebP hints are injected via the Blade helpers in
 * helpers/image.php — this middleware handles the HTTP layer only.
 */
final class OptimizeAssets
{
    // Extensions that are fingerprinted by Vite (safe for 1-year immutable cache)
    private const IMMUTABLE_EXTENSIONS = ['js', 'css', 'woff', 'woff2', 'ttf', 'otf'];

    // Extensions for user-uploaded or dynamic images (shorter cache)
    private const IMAGE_EXTENSIONS = ['webp', 'avif', 'jpg', 'jpeg', 'png', 'gif', 'svg', 'ico'];

    public function handle(Request $request, Closure $next): Response
    {
        /** @var Response $response */
        $response = $next($request);

        $path = $request->path();
        $ext  = strtolower(pathinfo($path, PATHINFO_EXTENSION));

        if (in_array($ext, self::IMMUTABLE_EXTENSIONS, true)) {
            // Vite adds a content hash → safe to cache forever at the edge
            $response->headers->set('Cache-Control', 'public, max-age=31536000, immutable');
            $response->headers->set('Vary', 'Accept-Encoding');
        } elseif (in_array($ext, self::IMAGE_EXTENSIONS, true)) {
            // Images: 7-day public cache, stale-while-revalidate for CDN
            $response->headers->set('Cache-Control', 'public, max-age=604800, stale-while-revalidate=86400');
            $response->headers->set('Vary', 'Accept, Accept-Encoding');
        }

        return $response;
    }
}
