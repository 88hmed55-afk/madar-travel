<?php

namespace Tests;

use App\Models\Branch;
use Database\Seeders\CoreSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Tests\Concerns\CreatesMadarFixtures;

abstract class TestCase extends BaseTestCase
{
    use CreatesMadarFixtures;
    use RefreshDatabase;

    /**
     * A test-only passphrase. It is never read from, or written to, production config.
     */
    protected const TEST_PASSWORD = 'madar-suite-passphrase-7Gx2!';

    protected function setUp(): void
    {
        parent::setUp();

        // All domain fixtures live in the in-memory SQLite test database only.
        $this->seed(CoreSeeder::class);
        $this->seedRolesAndPermissions();

        // The UI worker owns the Vite manifest; tests only assert rendered markup.
        $this->withoutVite();
    }

    /**
     * Routes live under an optional leading {locale} segment. Passing the
     * locale explicitly keeps generated URLs matchable in HTTP tests.
     *
     * @param array<string, mixed> $parameters
     */
    protected function localRoute(string $name, array $parameters = [], string $locale = 'en'): string
    {
        return route($name, array_merge(['locale' => $locale], $parameters));
    }

    /**
     * Deterministic RBAC setup that does not depend on admin credential env vars.
     */
    protected function seedRolesAndPermissions(): void
    {
        // CoreSeeder runs first so the MAIN branch exists as the Spatie team id.
        $branchId = Branch::where('code', 'MAIN')->value('id');
        abort_if(! $branchId, 500, 'CoreSeeder must run before role seeding.');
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

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
