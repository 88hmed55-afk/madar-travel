<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

final class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $branchId = Branch::where('code', 'MAIN')->value('id');
        abort_if(! $branchId, 500, 'CoreSeeder must run before RolePermissionSeeder.');

        // Roles and role assignments are branch-scoped in config/permission.php.
        app(PermissionRegistrar::class)->setPermissionsTeamId($branchId);

        $permissions = [
            'manage.content', 'manage.bookings', 'manage.finance', 'manage.suppliers',
            'manage.users', 'manage.settings', 'manage.secrets', 'approve.finance', 'approve.refunds',
        ];

        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        $matrix = [
            'Super Admin' => $permissions,
            'Company Admin' => ['manage.content', 'manage.bookings', 'manage.finance', 'manage.suppliers', 'manage.users', 'manage.settings'],
            'Branch Manager' => ['manage.content', 'manage.bookings', 'manage.suppliers'],
            'Reservations Agent' => ['manage.bookings', 'manage.content'],
            'Flight Agent' => ['manage.bookings', 'manage.suppliers'],
            'Hotel Agent' => ['manage.bookings', 'manage.suppliers'],
            'Finance Officer' => ['manage.finance', 'approve.finance', 'approve.refunds'],
            'Content Editor' => ['manage.content'],
            'Customer Support' => ['manage.bookings'],
            'Supplier' => [],
            'Customer' => [],
        ];

        foreach ($matrix as $name => $granted) {
            $role = Role::findOrCreate($name, 'web');
            $role->syncPermissions($granted);
        }

        $adminEmail = env('MADAR_ADMIN_EMAIL');
        $adminPassword = env('MADAR_ADMIN_PASSWORD');

        if ($adminEmail && $adminPassword) {
            $admin = User::firstOrCreate(
                ['email' => mb_strtolower($adminEmail)],
                [
                    'name' => 'MADAR Super Admin',
                    'password' => Hash::make($adminPassword),
                    'status' => 'active',
                    'branch_id' => $branchId,
                    'preferred_locale' => 'ar',
                    'timezone' => config('madar.timezone'),
                    'email_verified_at' => now(),
                ]
            );

            if (! $admin->branch_id) {
                $admin->forceFill(['branch_id' => $branchId])->save();
            }

            $admin->syncRoles(['Super Admin']);
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
