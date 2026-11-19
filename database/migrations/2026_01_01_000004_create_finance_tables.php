<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_methods', function (Blueprint $table) {
            $table->id();
            $table->string('code', 40)->unique();
            $table->string('name', 120);
            $table->string('name_ar', 120)->nullable();
            $table->text('instructions')->nullable();
            $table->text('instructions_ar')->nullable();
            $table->unsignedBigInteger('currency_id')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
            $table->foreign('currency_id')->references('id')->on('currencies')->restrictOnDelete();
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('booking_id');
            $table->string('payment_no', 32)->unique();
            $table->unsignedBigInteger('method_id')->nullable();
            $table->unsignedBigInteger('currency_id');
            $table->decimal('amount', 19, 4);
            $table->decimal('base_amount', 19, 4)->default(0);
            $table->json('fx_snapshot')->nullable();
            $table->string('status', 30)->default('initiated')->index();
            $table->string('external_reference', 120)->nullable();
            $table->string('idempotency_key', 120)->nullable()->unique();
            $table->timestamp('received_at')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();
            $table->index(['booking_id', 'status']);
            $table->foreign('booking_id')->references('id')->on('bookings')->restrictOnDelete();
            $table->foreign('method_id')->references('id')->on('payment_methods')->restrictOnDelete();
            $table->foreign('currency_id')->references('id')->on('currencies')->restrictOnDelete();
        });

        Schema::create('payment_reviews', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('payment_id');
            $table->unsignedBigInteger('reviewer_id')->nullable();
            $table->string('decision', 20); // approve | reject | clarify
            $table->text('reason')->nullable();
            $table->timestamp('reviewed_at');
            $table->timestamps();
            $table->index(['payment_id', 'decision']);
            $table->foreign('payment_id')->references('id')->on('payments')->restrictOnDelete();
        });

        Schema::create('payment_evidence', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('payment_id');
            $table->unsignedBigInteger('media_id');
            $table->unsignedBigInteger('uploaded_by')->nullable();
            $table->timestamp('uploaded_at');
            $table->timestamps();
            $table->foreign('payment_id')->references('id')->on('payments')->restrictOnDelete();
            $table->foreign('media_id')->references('id')->on('media')->restrictOnDelete();
        });

        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('booking_id');
            $table->string('invoice_no', 32)->unique();
            $table->unsignedBigInteger('currency_id');
            $table->decimal('subtotal', 19, 4)->default(0);
            $table->decimal('tax', 19, 4)->default(0);
            $table->decimal('total', 19, 4)->default(0);
            $table->json('fx_snapshot')->nullable();
            $table->string('status', 20)->default('draft')->index();
            $table->timestamp('issued_at')->nullable();
            $table->unsignedBigInteger('issued_by')->nullable();
            $table->timestamps();
            $table->foreign('booking_id')->references('id')->on('bookings')->restrictOnDelete();
            $table->foreign('currency_id')->references('id')->on('currencies')->restrictOnDelete();
        });

        Schema::create('invoice_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('invoice_id');
            $table->string('description', 400);
            $table->unsignedInteger('quantity')->default(1);
            $table->decimal('unit_price', 19, 4);
            $table->decimal('tax', 19, 4)->default(0);
            $table->decimal('total', 19, 4);
            $table->timestamps();
            $table->foreign('invoice_id')->references('id')->on('invoices')->restrictOnDelete();
        });

        Schema::create('refunds', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('payment_id');
            $table->unsignedBigInteger('booking_id');
            $table->string('refund_no', 32)->unique();
            $table->unsignedBigInteger('currency_id');
            $table->decimal('amount', 19, 4);
            $table->decimal('base_amount', 19, 4)->default(0);
            $table->text('reason')->nullable();
            $table->json('policy_snapshot')->nullable();
            $table->string('status', 20)->default('requested')->index();
            $table->unsignedBigInteger('requested_by')->nullable();
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();
            $table->foreign('payment_id')->references('id')->on('payments')->restrictOnDelete();
            $table->foreign('booking_id')->references('id')->on('bookings')->restrictOnDelete();
            $table->foreign('currency_id')->references('id')->on('currencies')->restrictOnDelete();
        });

        Schema::create('financial_adjustments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('booking_id');
            $table->string('type', 30); // charge | credit
            $table->decimal('amount', 19, 4);
            $table->unsignedBigInteger('currency_id');
            $table->text('reason');
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->timestamps();
            $table->foreign('booking_id')->references('id')->on('bookings')->restrictOnDelete();
            $table->foreign('currency_id')->references('id')->on('currencies')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        foreach ([
            'financial_adjustments', 'refunds', 'invoice_items', 'invoices', 'payment_evidence',
            'payment_reviews', 'payments', 'payment_methods',
        ] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
