<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('currencies', function (Blueprint $table) {
            $table->id();
            $table->char('code', 3)->unique();
            $table->string('name', 120);
            $table->string('name_ar', 120)->nullable();
            $table->string('symbol', 10);
            $table->unsignedTinyInteger('decimal_places')->default(2);
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('branches', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->string('name_ar', 150)->nullable();
            $table->string('code', 30)->unique();
            $table->string('timezone', 64)->default('Asia/Aden');
            $table->string('locale', 5)->default('ar');
            $table->unsignedBigInteger('base_currency_id')->nullable();
            $table->text('address')->nullable();
            $table->string('phone', 30)->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
            $table->foreign('base_currency_id')->references('id')->on('currencies')->restrictOnDelete();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->foreign('branch_id')->references('id')->on('branches')->nullOnDelete();
        });

        Schema::create('company_settings', function (Blueprint $table) {
            $table->id();
            $table->string('company_name', 200);
            $table->string('company_name_ar', 200)->nullable();
            $table->string('legal_name', 200)->nullable();
            $table->unsignedBigInteger('base_currency_id');
            $table->string('locale', 5)->default('ar');
            $table->string('timezone', 64)->default('Asia/Aden');
            $table->string('booking_prefix', 12)->default('MDR');
            $table->string('phone', 30)->nullable();
            $table->string('email', 120)->nullable();
            $table->text('address')->nullable();
            $table->string('tax_registration', 60)->nullable();
            $table->text('working_hours')->nullable();
            $table->timestamps();
            $table->foreign('base_currency_id')->references('id')->on('currencies')->restrictOnDelete();
        });

        Schema::create('exchange_rates', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('from_currency_id');
            $table->unsignedBigInteger('to_currency_id');
            $table->decimal('rate', 19, 8);
            $table->string('source', 80);
            $table->timestamp('valid_from');
            $table->timestamp('valid_to')->nullable();
            $table->unsignedBigInteger('entered_by')->nullable();
            $table->timestamps();
            $table->index(['from_currency_id', 'to_currency_id', 'valid_from'], 'exchange_rates_pair_date_idx');
            $table->foreign('from_currency_id')->references('id')->on('currencies')->restrictOnDelete();
            $table->foreign('to_currency_id')->references('id')->on('currencies')->restrictOnDelete();
        });

        Schema::create('tax_rules', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('name_ar', 120)->nullable();
            $table->decimal('rate', 8, 4);
            $table->string('applies_to', 40)->index();
            $table->string('jurisdiction', 80)->nullable();
            $table->date('effective_from');
            $table->date('effective_to')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('fee_rules', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('name_ar', 120)->nullable();
            $table->string('type', 20); // fixed | percent
            $table->decimal('amount', 19, 4)->default(0);
            $table->string('applies_to', 40)->index();
            $table->json('conditions_json')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('countries', function (Blueprint $table) {
            $table->id();
            $table->char('iso2', 2)->unique();
            $table->char('iso3', 3)->nullable()->unique();
            $table->string('name', 120);
            $table->string('name_ar', 120)->nullable();
            $table->string('continent', 40)->nullable()->index();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('cities', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('country_id');
            $table->string('name', 120);
            $table->string('name_ar', 120)->nullable();
            $table->string('timezone', 64)->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
            $table->index(['country_id', 'name']);
            $table->foreign('country_id')->references('id')->on('countries')->restrictOnDelete();
        });

        Schema::create('cancellation_policies', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->string('name_ar', 150)->nullable();
            $table->unsignedSmallInteger('version')->default(1);
            $table->json('rules_json');
            $table->date('effective_from');
            $table->date('effective_to')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
            $table->unique(['name', 'version']);
        });

        Schema::create('service_types', function (Blueprint $table) {
            $table->id();
            $table->string('code', 40)->unique();
            $table->string('name', 120);
            $table->string('name_ar', 120)->nullable();
            $table->boolean('requires_documents')->default(false);
            $table->string('default_workflow', 60)->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('media', function (Blueprint $table) {
            $table->id();
            $table->string('disk', 30)->default('public');
            $table->string('path', 255);
            $table->string('mime', 100);
            $table->unsignedBigInteger('size');
            $table->unsignedInteger('width')->nullable();
            $table->unsignedInteger('height')->nullable();
            $table->string('alt_text', 200)->nullable();
            $table->string('alt_text_ar', 200)->nullable();
            $table->string('visibility', 20)->default('public')->index();
            $table->unsignedBigInteger('uploaded_by')->nullable();
            $table->timestamps();
            $table->index(['visibility', 'mime']);
        });

        Schema::create('idempotency_keys', function (Blueprint $table) {
            $table->id();
            $table->string('scope', 60);
            $table->string('idempotency_key', 120);
            $table->string('response_reference', 120)->nullable();
            $table->json('result_snapshot')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
            $table->unique(['scope', 'idempotency_key'], 'idempotency_scope_key_unique');
        });

        Schema::create('otp_codes', function (Blueprint $table) {
            $table->id();
            $table->string('channel', 30); // email | phone
            $table->string('destination', 191);
            $table->string('purpose', 40);
            $table->string('code_hash', 64);
            $table->unsignedTinyInteger('attempts')->default(0);
            $table->timestamp('expires_at');
            $table->timestamp('used_at')->nullable();
            $table->timestamps();
            $table->index(['channel', 'destination', 'purpose', 'expires_at'], 'otp_lookup_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('otp_codes');
        Schema::dropIfExists('idempotency_keys');
        Schema::dropIfExists('media');
        Schema::dropIfExists('service_types');
        Schema::dropIfExists('cancellation_policies');
        Schema::dropIfExists('cities');
        Schema::dropIfExists('countries');
        Schema::dropIfExists('fee_rules');
        Schema::dropIfExists('tax_rules');
        Schema::dropIfExists('exchange_rates');
        Schema::dropIfExists('company_settings');
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['branch_id']);
        });
        Schema::dropIfExists('branches');
        Schema::dropIfExists('currencies');
    }
};
