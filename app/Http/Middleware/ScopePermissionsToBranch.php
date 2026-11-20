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
        // Permissions stay bound to the user's assigned branch. The branch
        // switcher only changes the data scope, never the role source.
        $branchId = $request->user()?->branch_id
            ?: Branch::where('code', 'MAIN')->value('id');

        if ($branchId) {
            app(PermissionRegistrar::class)->setPermissionsTeamId($branchId);
        }

        // Validate/forget any stale or unauthorized branch selection before
        // controllers call madar_current_branch_id(). This must happen after
        // the team id is set: BranchScope checks roles, and Spatie caches the
        // loaded roles relation on the user instance.
        if ($request->user()) {
            \App\Support\BranchScope::currentId();
        }

        return $next($request);
    }
}
