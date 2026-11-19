<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable()->unique();
            $table->unsignedBigInteger('branch_id')->nullable()->index();
            $table->string('customer_no', 30)->unique();
            $table->string('name', 150);
            $table->string('email', 150)->nullable()->index();
            $table->string('phone', 30)->nullable()->index();
            $table->string('preferred_locale', 5)->default('ar');
            $table->json('consents')->nullable();
            $table->string('lead_status', 30)->default('new')->index();
            $table->text('internal_notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();
        });

        Schema::create('travelers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('customer_id')->nullable();
            $table->string('first_name', 100);
            $table->string('last_name', 100);
            $table->date('birth_date')->nullable();
            $table->string('nationality', 3)->nullable();
            $table->string('document_type', 30)->nullable();
            $table->text('document_number_encrypted')->nullable();
            $table->date('document_expiry')->nullable();
            $table->timestamps();
            $table->index(['customer_id', 'last_name']);
            $table->foreign('customer_id')->references('id')->on('customers')->restrictOnDelete();
        });

        Schema::create('booking_requests', function (Blueprint $table) {
            $table->id();
            $table->string('public_reference', 32)->unique();
            $table->unsignedBigInteger('customer_id')->nullable();
            $table->unsignedBigInteger('branch_id')->nullable()->index();
            $table->string('service_type', 40)->index();
            $table->unsignedBigInteger('service_ref_id')->nullable();
            $table->string('source', 30)->default('website');
            $table->string('status', 30)->default('new_request')->index();
            $table->json('contact_snapshot');
            $table->text('notes')->nullable();
            $table->string('idempotency_key', 120)->nullable()->unique();
            $table->unsignedBigInteger('assigned_to')->nullable();
            $table->timestamps();
            $table->foreign('customer_id')->references('id')->on('customers')->restrictOnDelete();
        });

        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_no', 32)->unique();
            $table->unsignedBigInteger('booking_request_id')->nullable()->unique();
            $table->unsignedBigInteger('customer_id')->nullable();
            $table->unsignedBigInteger('branch_id')->nullable()->index();
            $table->unsignedBigInteger('currency_id');
            $table->unsignedBigInteger('cancellation_policy_id')->nullable();
            $table->string('status', 30)->default('awaiting_payment')->index();
            $table->string('payment_status', 30)->default('initiated')->index();
            $table->string('supplier_status', 30)->default('not_required');
            $table->decimal('subtotal', 19, 4)->default(0);
            $table->decimal('fees', 19, 4)->default(0);
            $table->decimal('tax', 19, 4)->default(0);
            $table->decimal('discount', 19, 4)->default(0);
            $table->decimal('total', 19, 4)->default(0);
            $table->decimal('base_total', 19, 4)->default(0);
            $table->json('fx_snapshot')->nullable();
            $table->json('policy_snapshot')->nullable();
            $table->text('terms_snapshot')->nullable();
            $table->unsignedBigInteger('assigned_to')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['status', 'created_at']);
            $table->index(['customer_id', 'created_at']);
            $table->foreign('booking_request_id')->references('id')->on('booking_requests')->restrictOnDelete();
            $table->foreign('customer_id')->references('id')->on('customers')->restrictOnDelete();
            $table->foreign('currency_id')->references('id')->on('currencies')->restrictOnDelete();
            $table->foreign('cancellation_policy_id')->references('id')->on('cancellation_policies')->restrictOnDelete();
        });

        Schema::table('seat_allocations', function (Blueprint $table) {
            $table->foreign('booking_id')->references('id')->on('bookings')->restrictOnDelete();
        });

        Schema::create('booking_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('booking_id');
            $table->string('item_type', 40); // package | departure | flight | hotel | service
            $table->unsignedBigInteger('item_ref')->nullable();
            $table->string('description_snapshot', 500);
            $table->unsignedInteger('qty')->default(1);
            $table->decimal('unit_price', 19, 4);
            $table->decimal('total', 19, 4);
            $table->unsignedBigInteger('currency_id');
            $table->json('meta')->nullable();
            $table->timestamps();
            $table->index(['booking_id', 'item_type']);
            $table->foreign('booking_id')->references('id')->on('bookings')->restrictOnDelete();
            $table->foreign('currency_id')->references('id')->on('currencies')->restrictOnDelete();
        });

        Schema::create('booking_travelers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('booking_id');
            $table->unsignedBigInteger('traveler_id');
            $table->unsignedBigInteger('item_id')->nullable();
            $table->string('traveler_role', 30)->default('adult');
            $table->timestamps();
            $table->unique(['booking_id', 'traveler_id', 'item_id'], 'booking_travelers_unique');
            $table->foreign('booking_id')->references('id')->on('bookings')->restrictOnDelete();
            $table->foreign('traveler_id')->references('id')->on('travelers')->restrictOnDelete();
            $table->foreign('item_id')->references('id')->on('booking_items')->restrictOnDelete();
        });

        Schema::create('booking_status_history', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('booking_id');
            $table->string('from_status', 30)->nullable();
            $table->string('to_status', 30);
            $table->string('reason', 300)->nullable();
            $table->unsignedBigInteger('actor_id')->nullable();
            $table->timestamp('occurred_at');
            $table->json('metadata')->nullable();
            $table->timestamps();
            $table->index(['booking_id', 'occurred_at']);
            $table->foreign('booking_id')->references('id')->on('bookings')->restrictOnDelete();
        });

        Schema::create('quotes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('booking_id');
            $table->string('quote_no', 32)->unique();
            $table->unsignedSmallInteger('version')->default(1);
            $table->unsignedBigInteger('currency_id');
            $table->decimal('subtotal', 19, 4)->default(0);
            $table->decimal('fees', 19, 4)->default(0);
            $table->decimal('taxes', 19, 4)->default(0);
            $table->decimal('discount', 19, 4)->default(0);
            $table->decimal('total', 19, 4)->default(0);
            $table->decimal('deposit', 19, 4)->nullable();
            $table->json('fx_snapshot')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->string('status', 20)->default('draft')->index();
            $table->text('terms_snapshot')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();
            $table->index(['booking_id', 'version']);
            $table->foreign('booking_id')->references('id')->on('bookings')->restrictOnDelete();
            $table->foreign('currency_id')->references('id')->on('currencies')->restrictOnDelete();
        });

        Schema::create('quote_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('quote_id');
            $table->string('description', 400);
            $table->unsignedInteger('qty')->default(1);
            $table->decimal('unit_price', 19, 4);
            $table->decimal('tax', 19, 4)->default(0);
            $table->decimal('discount', 19, 4)->default(0);
            $table->decimal('total', 19, 4);
            $table->string('service_ref', 100)->nullable();
            $table->timestamps();
            $table->foreign('quote_id')->references('id')->on('quotes')->restrictOnDelete();
        });

        Schema::create('booking_policy_acceptances', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('booking_id');
            $table->unsignedBigInteger('policy_id')->nullable();
            $table->unsignedSmallInteger('version_snapshot');
            $table->string('accepted_by', 150);
            $table->timestamp('accepted_at');
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
            $table->foreign('booking_id')->references('id')->on('bookings')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('seat_allocations', function (Blueprint $table) {
            $table->dropForeign(['booking_id']);
        });
        foreach ([
            'booking_policy_acceptances', 'quote_items', 'quotes', 'booking_status_history',
            'booking_travelers', 'booking_items', 'bookings', 'booking_requests', 'travelers', 'customers',
        ] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
