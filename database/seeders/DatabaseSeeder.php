<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the minimum operational data required by a fresh MADAR installation.
     *
     * Core data is seeded first because branch-scoped RBAC needs the main branch
     * id before roles are assigned. Demo content is deliberately kept out of
     * the default chain and must never be used in production.
     */
    public function run(): void
    {
        $this->call([
            CoreSeeder::class,
            RolePermissionSeeder::class,
        ]);
    }
}
