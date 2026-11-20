<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Follow-up to 2026_11_20_000001: Laravel reports MySQL unique indexes
     * with a "btree" type and a separate "unique" flag, so the original
     * type-based check left the legacy global slug constraint in place.
     */
    public function up(): void
    {
        foreach (Schema::getIndexes('destinations') as $index) {
            $columns = (array) ($index['columns'] ?? []);
            if (! empty($index['unique'])
                && empty($index['primary'])
                && in_array('slug', $columns, true)
                && ! empty($index['name'])) {
                Schema::table('destinations', fn (Blueprint $table) => $table->dropIndex($index['name']));
            }
        }
    }

    public function down(): void
    {
        $hasUnique = collect(Schema::getIndexes('destinations'))->contains(
            fn ($index) => ! empty($index['unique'])
                && empty($index['primary'])
                && in_array('slug', (array) ($index['columns'] ?? []), true)
        );

        $duplicateSlugs = DB::table('destinations')
            ->select('slug', DB::raw('COUNT(*) as total'))
            ->groupBy('slug')
            ->having('total', '>', 1)
            ->count();

        if (! $hasUnique && $duplicateSlugs === 0) {
            Schema::table('destinations', function (Blueprint $table): void {
                $table->string('slug', 191)->unique()->change();
            });
        }
    }
};
