<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * Explicit entry point for the local MADAR demo layer.
 *
 * Deliberately absent from DatabaseSeeder's default chain: demo content must
 * never be loaded in production by accident.
 */
final class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            DemoMediaSeeder::class,
            DemoContentSeeder::class,
        ]);
    }
}
