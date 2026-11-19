<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

final class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->route('locale');

        if (! in_array($locale, config('madar.supported_locales'), true)) {
            $locale = $request->session()->get('locale', config('madar.default_locale'));
        }

        if (! in_array($locale, config('madar.supported_locales'), true)) {
            $locale = 'ar';
        }

        app()->setLocale($locale);

        // Routes are declared under an optional leading {locale} segment.
        // Supplying the active locale as a URL default keeps route() output
        // aligned with the routes that actually match incoming requests.
        URL::defaults(['locale' => $locale]);

        // Controllers receive route parameters positionally. On localized
        // routes the optional prefix has been consumed here and must not
        // shift the first real parameter. Routes that require an explicit
        // {locale} parameter (the language switcher) keep it for the controller.
        $route = $request->route();
        if ($route && array_key_exists('locale', $route->getOptionalParameterNames())) {
            $route->forgetParameter('locale');
        }

        $request->session()->put('locale', $locale);

        View::share('locale', $locale);
        View::share('direction', $locale === 'ar' ? 'rtl' : 'ltr');

        return $next($request);
    }
}
