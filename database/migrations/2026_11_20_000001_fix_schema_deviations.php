<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('notification_deliveries', 'provider_reference')) {
            Schema::table('notification_deliveries', function (Blueprint $table): void {
                $table->string('provider_reference', 120)->nullable()->after('attempts');
            });
        }

        // Destinations are localized: a single global slug prevented valid
        // AR/EN variants. Move slug ownership to the translation table.
        if (! Schema::hasColumn('destination_translations', 'slug')) {
            Schema::table('destination_translations', function (Blueprint $table): void {
                $table->string('slug', 191)->nullable()->after('locale');
            });
        }

        $legacySlugs = DB::table('destination_translations as dt')
            ->join('destinations as d', 'd.id', '=', 'dt.destination_id')
            ->whereNull('dt.slug')
            ->select('dt.id as translation_id', 'd.slug')
            ->get();

        foreach ($legacySlugs as $legacy) {
            DB::table('destination_translations')
                ->where('id', $legacy->translation_id)
                ->update(['slug' => $legacy->slug]);
        }

        foreach (Schema::getIndexes('destinations') as $index) {
            $columns = (array) ($index['columns'] ?? []);
            if (! empty($index['unique'])
                && empty($index['primary'])
                && in_array('slug', $columns, true)
                && ! empty($index['name'])) {
                Schema::table('destinations', fn (Blueprint $table) => $table->dropIndex($index['name']));
            }
        }

        if (! Schema::hasIndex('destination_translations', 'destination_translations_locale_slug_unique', 'unique')) {
            Schema::table('destination_translations', function (Blueprint $table): void {
                $table->unique(['locale', 'slug'], 'destination_translations_locale_slug_unique');
            });
        }

        // An orphaned acceptance cannot be safely tied to a policy; clear only
        // the invalid pointer so the real foreign key can be enforced.
        if (! Schema::hasForeignKey('booking_policy_acceptances', 'booking_policy_acceptances_policy_id_foreign')) {
            $validPolicyIds = DB::table('cancellation_policies')->pluck('id')->all();
            DB::table('booking_policy_acceptances')
                ->whereNotNull('policy_id')
                ->whereNotIn('policy_id', $validPolicyIds)
                ->update(['policy_id' => null]);

            Schema::table('booking_policy_acceptances', function (Blueprint $table): void {
                $table->foreign('policy_id', 'booking_policy_acceptances_policy_id_foreign')
                    ->references('id')->on('cancellation_policies')
                    ->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasForeignKey('booking_policy_acceptances', 'booking_policy_acceptances_policy_id_foreign')) {
            Schema::table('booking_policy_acceptances', function (Blueprint $table): void {
                $table->dropForeign('booking_policy_acceptances_policy_id_foreign');
            });
        }

        if (Schema::hasIndex('destination_translations', 'destination_translations_locale_slug_unique', 'unique')) {
            Schema::table('destination_translations', function (Blueprint $table): void {
                $table->dropIndex('destination_translations_locale_slug_unique');
            });
        }

        if (Schema::hasColumn('destination_translations', 'slug')) {
            Schema::table('destination_translations', function (Blueprint $table): void {
                $table->dropColumn('slug');
            });
        }

        if (! Schema::hasIndex('destinations', 'destinations_slug_unique', 'unique')) {
            Schema::table('destinations', function (Blueprint $table): void {
                $table->string('slug', 191)->unique()->change();
            });
        }

        if (Schema::hasColumn('notification_deliveries', 'provider_reference')) {
            Schema::table('notification_deliveries', function (Blueprint $table): void {
                $table->dropColumn('provider_reference');
            });
        }
    }
};
