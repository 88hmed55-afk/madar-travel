<?php

namespace App\Support;

use App\Models\Branch;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Central branch data scope for admin screens.
 *
 * Spatie's team id controls which permissions resolve; it does not filter
 * business records. Every admin list and single-record action must therefore
 * pass through this helper so a user can never reach another branch by URL.
 */
final class BranchScope
{
    /** @return array<int, int> */
    public static function allowedBranchIds(?Authenticatable $user = null): array
    {
        $user ??= auth()->user();

        if (! $user) {
            return [];
        }

        if (method_exists($user, 'hasAnyRole') && $user->hasAnyRole(['Super Admin', 'Company Admin'])) {
            return Branch::query()->where('is_active', true)->pluck('id')->map(fn ($id) => (int) $id)->all();
        }

        return $user->branch_id ? [(int) $user->branch_id] : [];
    }

    public static function currentId(): ?int
    {
        $user = auth()->user();

        if (! $user) {
            return null;
        }

        $allowed = self::allowedBranchIds($user);

        if (session()->exists('branch_id')) {
            $selected = session('branch_id');

            // An explicit empty selection means "all branches" and is only valid
            // for users who are allowed to see more than one branch.
            if ($selected === '' || $selected === null) {
                return count($allowed) > 1 ? null : ($allowed[0] ?? null);
            }

            if (in_array((int) $selected, $allowed, true)) {
                return (int) $selected;
            }

            session()->forget('branch_id');
        }

        return $user->branch_id && in_array((int) $user->branch_id, $allowed, true)
            ? (int) $user->branch_id
            : null;
    }

    /**
     * @param  Builder<Model>  $query
     * @return Builder<Model>
     */
    public static function apply($query, string $column = 'branch_id', ?string $relation = null)
    {
        $branchId = self::currentId();

        if (! $branchId) {
            return $query;
        }

        if ($relation) {
            return $query->whereHas($relation, fn ($q) => $q->where($column, $branchId));
        }

        return $query->where($column, $branchId);
    }

    /**
     * Abort with 404 (not 403) so record existence cannot be enumerated across
     * branches.
     */
    public static function authorize(Model $model): void
    {
        $branchId = self::currentId();

        if (! $branchId) {
            return;
        }

        $recordBranchId = $model->branch_id ?? null;

        if (! $recordBranchId) {
            foreach (['booking', 'customer', 'searchRequest.booking', 'booking.customer'] as $relation) {
                $candidate = data_get($model, $relation.'.branch_id');
                if ($candidate) {
                    $recordBranchId = $candidate;
                    break;
                }
            }
        }

        abort_unless($recordBranchId && (int) $recordBranchId === $branchId, 404);
    }
}
