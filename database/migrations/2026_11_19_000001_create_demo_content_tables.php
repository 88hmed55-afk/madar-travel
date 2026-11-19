<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Additive-only tables for the MADAR demo data layer.
 *
 * Nothing in the operational schema is changed or dropped. All new tables are
 * dedicated to clearly labelled local demo content (testimonials, hotel
 * profiles and non-bookable flight routes).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('testimonials')) {
            Schema::create('testimonials', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('customer_id')->nullable();
                $table->unsignedBigInteger('media_id')->nullable();
                $table->unsignedTinyInteger('rating');
                $table->string('status', 20)->default('published')->index();
                $table->unsignedInteger('sort_order')->default(0)->index();
                $table->timestamps();

                $table->foreign('customer_id')->references('id')->on('customers')->nullOnDelete();
                $table->foreign('media_id')->references('id')->on('media')->nullOnDelete();
            });
        }

        if (! Schema::hasTable('testimonial_translations')) {
            Schema::create('testimonial_translations', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('testimonial_id');
                $table->string('locale', 5);
                $table->string('name', 150);
                $table->string('role', 190)->nullable();
                $table->longText('quote');
                $table->timestamps();

                $table->unique(['testimonial_id', 'locale'], 'testimonial_translations_unique');
                $table->foreign('testimonial_id')->references('id')->on('testimonials')->cascadeOnDelete();
            });
        }

        if (! Schema::hasTable('hotel_profiles')) {
            Schema::create('hotel_profiles', function (Blueprint $table) {
                $table->id();
                $table->string('slug', 191)->unique();
                $table->string('name', 190);
                $table->string('name_ar', 190)->nullable();
                $table->unsignedBigInteger('city_id');
                $table->unsignedBigInteger('country_id')->nullable();
                $table->unsignedBigInteger('cover_media_id')->nullable();
                $table->unsignedBigInteger('currency_id');
                $table->unsignedTinyInteger('rating')->default(3);
                $table->json('amenities')->nullable();
                $table->text('description')->nullable();
                $table->text('description_ar')->nullable();
                $table->decimal('price_from', 19, 4)->default(0);
                $table->string('status', 20)->default('published')->index();
                $table->unsignedInteger('sort_order')->default(0)->index();
                $table->timestamps();

                $table->foreign('city_id')->references('id')->on('cities')->restrictOnDelete();
                $table->foreign('country_id')->references('id')->on('countries')->restrictOnDelete();
                $table->foreign('cover_media_id')->references('id')->on('media')->nullOnDelete();
                $table->foreign('currency_id')->references('id')->on('currencies')->restrictOnDelete();
            });
        }

        if (! Schema::hasTable('hotel_profile_translations')) {
            Schema::create('hotel_profile_translations', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('hotel_profile_id');
                $table->string('locale', 5);
                $table->string('name', 190);
                $table->string('slug', 191)->nullable();
                $table->string('summary', 500)->nullable();
                $table->longText('body')->nullable();
                $table->timestamps();

                $table->unique(['hotel_profile_id', 'locale'], 'hotel_profile_translations_unique');
                $table->unique(['locale', 'slug'], 'hotel_profile_translations_locale_slug_unique');
                $table->foreign('hotel_profile_id')->references('id')->on('hotel_profiles')->cascadeOnDelete();
            });
        }

        if (! Schema::hasTable('flight_routes')) {
            Schema::create('flight_routes', function (Blueprint $table) {
                $table->id();
                $table->char('origin', 3);
                $table->char('destination', 3);
                $table->string('origin_en', 120);
                $table->string('origin_ar', 120)->nullable();
                $table->string('destination_en', 120);
                $table->string('destination_ar', 120)->nullable();
                $table->string('carrier', 80);
                $table->string('flight_no', 30);
                $table->unsignedSmallInteger('duration_minutes');
                $table->string('image_key', 120)->nullable();
                $table->unsignedInteger('sort_order')->default(0)->index();
                $table->boolean('is_active')->default(true)->index();
                $table->timestamps();

                $table->unique(['origin', 'destination', 'flight_no'], 'flight_routes_route_unique');
                $table->index(['is_active', 'sort_order'], 'flight_routes_active_sort_idx');
            });
        }
    }

    public function down(): void
    {
        // Only demo-owned additive tables are removed; operational tables are untouched.
        foreach ([
            'flight_routes',
            'hotel_profile_translations',
            'hotel_profiles',
            'testimonial_translations',
            'testimonials',
        ] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
