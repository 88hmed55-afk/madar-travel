<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

final class LanguageController extends Controller
{
    public function switch(Request $request, string $locale)
    {
        abort_unless(in_array($locale, config('madar.supported_locales'), true), 404);

        $request->session()->put('locale', $locale);

        // The locale prefix on a URL always wins over the session value in
        // SetLocale. Redirecting back to the old /ar or /en URL would
        // therefore immediately undo the switch. Rebuild the referring path
        // with the new locale prefix instead, and never trust an external
        // host from the Referer header.
        $referer = $request->headers->get('referer');
        $path = null;
        $query = null;

        if (is_string($referer) && $referer !== '') {
            $parts = parse_url($referer);
            $sameHost = ! isset($parts['host'])
                || strcasecmp((string) $parts['host'], $request->getHost()) === 0;

            if ($sameHost) {
                $path = isset($parts['path']) ? (string) $parts['path'] : null;
                $query = isset($parts['query']) ? (string) $parts['query'] : null;
            }
        }

        if (! is_string($path) || $path === '') {
            return redirect()->to(url('/'.$locale));
        }

        $segments = array_values(array_filter(
            explode('/', trim($path, '/')),
            static fn ($segment) => $segment !== ''
        ));

        // Drop an existing locale prefix, or a language-switch URL if the
        // form was submitted from a stale page.
        if (isset($segments[0]) && in_array($segments[0], config('madar.supported_locales'), true)) {
            array_shift($segments);
        } elseif (isset($segments[0], $segments[1]) && $segments[0] === 'language') {
            array_shift($segments);
            array_shift($segments);
        }

        $target = '/'.$locale.(count($segments) ? '/'.implode('/', $segments) : '');

        if (is_string($query) && $query !== '') {
            $target .= '?'.$query;
        }

        return redirect()->to(url($target));
    }
}
