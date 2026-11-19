<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('destinations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('city_id');
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->string('slug', 191)->unique();
            $table->string('status', 20)->default('draft')->index();
            $table->unsignedBigInteger('cover_media_id')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_featured')->default(false)->index();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->foreign('city_id')->references('id')->on('cities')->restrictOnDelete();
            $table->foreign('parent_id')->references('id')->on('destinations')->restrictOnDelete();
        });

        Schema::create('destination_translations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('destination_id');
            $table->string('locale', 5);
            $table->string('title', 190);
            $table->string('summary', 500)->nullable();
            $table->longText('body')->nullable();
            $table->string('best_time', 200)->nullable();
            $table->string('seo_title', 190)->nullable();
            $table->string('seo_description', 300)->nullable();
            $table->timestamps();
            $table->unique(['destination_id', 'locale']);
            $table->foreign('destination_id')->references('id')->on('destinations')->cascadeOnDelete();
        });

        Schema::create('travel_packages', function (Blueprint $table) {
            $table->id();
            $table->string('code', 40)->unique();
            $table->unsignedBigInteger('destination_id');
            $table->unsignedBigInteger('cancellation_policy_id')->nullable();
            $table->string('status', 20)->default('draft')->index();
            $table->unsignedTinyInteger('duration_days')->default(1);
            $table->unsignedTinyInteger('duration_nights')->default(0);
            $table->string('service_type', 40)->default('package')->index();
            $table->string('meeting_point', 300)->nullable();
            $table->boolean('is_featured')->default(false)->index();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->foreign('destination_id')->references('id')->on('destinations')->restrictOnDelete();
            $table->foreign('cancellation_policy_id')->references('id')->on('cancellation_policies')->restrictOnDelete();
        });

        Schema::create('package_translations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('package_id');
            $table->string('locale', 5);
            $table->string('title', 190);
            $table->string('slug', 191);
            $table->string('summary', 500)->nullable();
            $table->longText('description')->nullable();
            $table->string('seo_title', 190)->nullable();
            $table->string('seo_description', 300)->nullable();
            $table->timestamps();
            $table->unique(['package_id', 'locale']);
            $table->unique(['locale', 'slug'], 'package_translations_locale_slug_unique');
            $table->foreign('package_id')->references('id')->on('travel_packages')->cascadeOnDelete();
        });

        Schema::create('package_itinerary_days', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('package_id');
            $table->unsignedSmallInteger('day_no');
            $table->string('title', 190);
            $table->string('title_ar', 190)->nullable();
            $table->longText('description')->nullable();
            $table->longText('description_ar')->nullable();
            $table->string('meals', 120)->nullable();
            $table->string('accommodation', 190)->nullable();
            $table->timestamps();
            $table->unique(['package_id', 'day_no']);
            $table->foreign('package_id')->references('id')->on('travel_packages')->cascadeOnDelete();
        });

        Schema::create('package_features', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('package_id');
            $table->string('feature_type', 30); // included | excluded | highlight
            $table->string('label', 190);
            $table->string('label_ar', 190)->nullable();
            $table->text('description')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
            $table->index(['package_id', 'feature_type']);
            $table->foreign('package_id')->references('id')->on('travel_packages')->cascadeOnDelete();
        });

        Schema::create('package_media', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('package_id');
            $table->unsignedBigInteger('media_id');
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_cover')->default(false);
            $table->timestamps();
            $table->unique(['package_id', 'media_id']);
            $table->foreign('package_id')->references('id')->on('travel_packages')->cascadeOnDelete();
            $table->foreign('media_id')->references('id')->on('media')->restrictOnDelete();
        });

        Schema::create('departures', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('package_id');
            $table->unsignedBigInteger('branch_id')->nullable();
            $table->string('code', 40)->unique();
            $table->timestamp('starts_at');
            $table->timestamp('ends_at')->nullable();
            $table->string('timezone', 64)->default('Asia/Aden');
            $table->timestamp('sales_cutoff_at')->nullable();
            $table->string('status', 20)->default('scheduled')->index();
            $table->boolean('sale_open')->default(true)->index();
            $table->decimal('deposit_amount', 19, 4)->nullable();
            $table->unsignedBigInteger('cancellation_policy_id')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['package_id', 'starts_at']);
            $table->foreign('package_id')->references('id')->on('travel_packages')->restrictOnDelete();
            $table->foreign('branch_id')->references('id')->on('branches')->restrictOnDelete();
            $table->foreign('cancellation_policy_id')->references('id')->on('cancellation_policies')->restrictOnDelete();
        });

        Schema::create('departure_prices', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('departure_id');
            $table->unsignedBigInteger('currency_id');
            $table->string('passenger_type', 30)->default('adult');
            $table->decimal('price', 19, 4);
            $table->decimal('fees', 19, 4)->default(0);
            $table->timestamp('valid_from')->nullable();
            $table->timestamp('valid_to')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
            $table->index(['departure_id', 'currency_id', 'passenger_type']);
            $table->foreign('departure_id')->references('id')->on('departures')->restrictOnDelete();
            $table->foreign('currency_id')->references('id')->on('currencies')->restrictOnDelete();
        });

        Schema::create('departure_inventory', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('departure_id');
            $table->string('inventory_key', 60)->default('default');
            $table->unsignedInteger('total_capacity');
            $table->unsignedInteger('held_count')->default(0);
            $table->unsignedInteger('confirmed_count')->default(0);
            $table->unsignedInteger('version')->default(0);
            $table->timestamps();
            $table->unique(['departure_id', 'inventory_key'], 'departure_inventory_unique');
            $table->foreign('departure_id')->references('id')->on('departures')->restrictOnDelete();
        });

        Schema::create('seat_allocations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('booking_id')->nullable();
            $table->unsignedBigInteger('departure_id');
            $table->string('inventory_key', 60)->default('default');
            $table->unsignedInteger('quantity');
            $table->string('status', 20)->default('held')->index();
            $table->timestamp('expires_at')->nullable();
            $table->timestamp('confirmed_at')->nullable();
            $table->string('idempotency_key', 120)->nullable()->unique();
            $table->timestamps();
            $table->index(['departure_id', 'status', 'expires_at'], 'seat_allocations_lookup_idx');
            $table->foreign('departure_id')->references('id')->on('departures')->restrictOnDelete();
        });

        Schema::create('inventory_movements', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('departure_id');
            $table->unsignedBigInteger('allocation_id')->nullable();
            $table->string('movement_type', 30);
            $table->integer('quantity');
            $table->unsignedBigInteger('actor_id')->nullable();
            $table->string('reason', 300)->nullable();
            $table->timestamps();
            $table->index(['departure_id', 'created_at']);
            $table->foreign('departure_id')->references('id')->on('departures')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        foreach ([
            'inventory_movements', 'seat_allocations', 'departure_inventory', 'departure_prices',
            'departures', 'package_media', 'package_features', 'package_itinerary_days',
            'package_translations', 'travel_packages', 'destination_translations', 'destinations',
        ] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
