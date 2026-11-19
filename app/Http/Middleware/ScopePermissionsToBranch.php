<?php

namespace App\Http\Middleware;

use App\Models\Branch;
use Closure;
use Illuminate\Http\Request;
use Spatie\Permission\PermissionRegistrar;
use Symfony\Component\HttpFoundation\Response;

/**
 * Spatie permissions are branch-scoped. Every web request establishes an
 * explicit team id before any role or permission check is performed, so role
 * assignment and authorization never fall back to a NULL branch pivot value.
 */
final class ScopePermissionsToBranch
{
    public function handle(Request $request, Closure $next): Response
    {
        $branchId = $request->user()?->branch_id
            ?: Branch::where('code', 'MAIN')->value('id');

        if ($branchId) {
            app(PermissionRegistrar::class)->setPermissionsTeamId($branchId);
        }

        return $next($request);
    }
}
