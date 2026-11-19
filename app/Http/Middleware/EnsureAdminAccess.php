<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class EnsureAdminAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless($request->user() !== null, 302);

        if (! $request->user()->can('access.admin')) {
            abort(403, __('messages.forbidden'));
        }

        if ($request->user()->status !== 'active') {
            auth()->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->with('error', __('messages.account_inactive'));
        }

        if ($this->requiresTwoFactor($request->user()) && ! $request->session()->get('madar.2fa_verified_at')) {
            return redirect()->route('2fa.verify');
        }

        return $next($request);
    }

    private function requiresTwoFactor($user): bool
    {
        return $user->hasAnyRole(['Super Admin', 'Company Admin', 'Finance Officer']);
    }
}
