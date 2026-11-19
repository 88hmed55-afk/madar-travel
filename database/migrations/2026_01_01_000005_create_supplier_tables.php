<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('suppliers', function (Blueprint $table) {
            $table->id();
            $table->string('name', 180);
            $table->string('name_ar', 180)->nullable();
            $table->string('code', 40)->unique();
            $table->string('supplier_type', 40)->index(); // airline | hotel | visa | transport | insurance | other
            $table->string('status', 20)->default('active')->index();
            $table->unsignedBigInteger('country_id')->nullable();
            $table->text('terms')->nullable();
            $table->string('credentials_reference', 120)->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->foreign('country_id')->references('id')->on('countries')->restrictOnDelete();
        });

        Schema::create('supplier_contacts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('supplier_id');
            $table->string('name', 120);
            $table->string('email', 150)->nullable();
            $table->string('phone', 30)->nullable();
            $table->string('role', 60)->nullable();
            $table->timestamps();
            $table->foreign('supplier_id')->references('id')->on('suppliers')->cascadeOnDelete();
        });

        Schema::create('supplier_services', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('supplier_id');
            $table->unsignedBigInteger('service_type_id');
            $table->string('contract_ref', 100)->nullable();
            $table->unsignedBigInteger('currency_id')->nullable();
            $table->text('terms')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
            $table->unique(['supplier_id', 'service_type_id', 'contract_ref'], 'supplier_services_unique');
            $table->foreign('supplier_id')->references('id')->on('suppliers')->cascadeOnDelete();
            $table->foreign('service_type_id')->references('id')->on('service_types')->restrictOnDelete();
            $table->foreign('currency_id')->references('id')->on('currencies')->restrictOnDelete();
        });

        Schema::create('supplier_requests', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('supplier_id');
            $table->unsignedBigInteger('booking_id')->nullable();
            $table->string('request_type', 40);
            $table->string('status', 25)->default('pending')->index();
            $table->string('external_reference', 120)->nullable();
            $table->json('redacted_payload')->nullable();
            $table->text('notes')->nullable();
            $table->unsignedBigInteger('handled_by')->nullable();
            $table->timestamps();
            $table->index(['supplier_id', 'status']);
            $table->foreign('supplier_id')->references('id')->on('suppliers')->restrictOnDelete();
            $table->foreign('booking_id')->references('id')->on('bookings')->restrictOnDelete();
        });

        Schema::create('flight_search_requests', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('booking_id')->nullable();
            $table->unsignedBigInteger('customer_id')->nullable();
            $table->string('trip_type', 20)->default('one_way');
            $table->string('origin', 10);
            $table->string('destination', 10);
            $table->date('departure_date');
            $table->date('return_date')->nullable();
            $table->json('passenger_mix');
            $table->string('cabin', 30)->default('economy');
            $table->string('status', 20)->default('pending')->index();
            $table->timestamps();
            $table->foreign('booking_id')->references('id')->on('bookings')->restrictOnDelete();
            $table->foreign('customer_id')->references('id')->on('customers')->restrictOnDelete();
        });

        Schema::create('flight_offers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('search_request_id');
            $table->unsignedBigInteger('supplier_id')->nullable();
            $table->string('offer_reference', 120)->nullable();
            $table->unsignedBigInteger('currency_id');
            $table->decimal('price', 19, 4);
            $table->decimal('taxes', 19, 4)->default(0);
            $table->timestamp('queried_at');
            $table->timestamp('expires_at')->nullable();
            $table->json('snapshot_redacted')->nullable();
            $table->string('status', 20)->default('quoted')->index();
            $table->timestamps();
            $table->index(['search_request_id', 'status']);
            $table->foreign('search_request_id')->references('id')->on('flight_search_requests')->restrictOnDelete();
            $table->foreign('supplier_id')->references('id')->on('suppliers')->restrictOnDelete();
            $table->foreign('currency_id')->references('id')->on('currencies')->restrictOnDelete();
        });

        Schema::create('flight_segments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('flight_offer_id');
            $table->unsignedSmallInteger('segment_no');
            $table->string('carrier', 80)->nullable();
            $table->string('flight_no', 30)->nullable();
            $table->string('origin', 10);
            $table->string('destination', 10);
            $table->timestamp('departs_at');
            $table->timestamp('arrives_at')->nullable();
            $table->string('timezone', 64)->nullable();
            $table->string('cabin', 30)->nullable();
            $table->string('baggage', 120)->nullable();
            $table->timestamps();
            $table->unique(['flight_offer_id', 'segment_no']);
            $table->foreign('flight_offer_id')->references('id')->on('flight_offers')->restrictOnDelete();
        });

        Schema::create('flight_tickets', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('booking_item_id');
            $table->unsignedBigInteger('traveler_id');
            $table->unsignedBigInteger('flight_offer_id')->nullable();
            $table->text('ticket_number_encrypted')->nullable();
            $table->string('issue_status', 20)->default('pending')->index();
            $table->timestamp('issued_at')->nullable();
            $table->string('supplier_reference', 120)->nullable();
            $table->timestamps();
            $table->foreign('booking_item_id')->references('id')->on('booking_items')->restrictOnDelete();
            $table->foreign('traveler_id')->references('id')->on('travelers')->restrictOnDelete();
            $table->foreign('flight_offer_id')->references('id')->on('flight_offers')->restrictOnDelete();
        });

        Schema::create('hotel_search_requests', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('booking_id')->nullable();
            $table->unsignedBigInteger('destination_id')->nullable();
            $table->date('check_in');
            $table->date('check_out');
            $table->unsignedSmallInteger('rooms_count')->default(1);
            $table->json('guest_mix');
            $table->string('status', 20)->default('pending')->index();
            $table->timestamps();
            $table->foreign('booking_id')->references('id')->on('bookings')->restrictOnDelete();
            $table->foreign('destination_id')->references('id')->on('destinations')->restrictOnDelete();
        });

        Schema::create('hotel_offers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('search_request_id');
            $table->unsignedBigInteger('supplier_id')->nullable();
            $table->string('property_name', 190);
            $table->string('room_type', 120)->nullable();
            $table->unsignedSmallInteger('room_capacity')->default(2);
            $table->unsignedBigInteger('currency_id');
            $table->decimal('total_price', 19, 4);
            $table->text('cancellation_terms')->nullable();
            $table->text('meal_plan')->nullable();
            $table->timestamp('queried_at');
            $table->timestamp('expires_at')->nullable();
            $table->json('snapshot_redacted')->nullable();
            $table->string('status', 20)->default('quoted')->index();
            $table->timestamps();
            $table->foreign('search_request_id')->references('id')->on('hotel_search_requests')->restrictOnDelete();
            $table->foreign('supplier_id')->references('id')->on('suppliers')->restrictOnDelete();
            $table->foreign('currency_id')->references('id')->on('currencies')->restrictOnDelete();
        });

        Schema::create('hotel_confirmations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('booking_item_id');
            $table->unsignedBigInteger('supplier_id')->nullable();
            $table->unsignedBigInteger('hotel_offer_id')->nullable();
            $table->string('confirmation_reference', 120)->nullable();
            $table->unsignedBigInteger('voucher_media_id')->nullable();
            $table->string('status', 20)->default('pending')->index();
            $table->timestamps();
            $table->foreign('booking_item_id')->references('id')->on('booking_items')->restrictOnDelete();
            $table->foreign('supplier_id')->references('id')->on('suppliers')->restrictOnDelete();
            $table->foreign('hotel_offer_id')->references('id')->on('hotel_offers')->restrictOnDelete();
            $table->foreign('voucher_media_id')->references('id')->on('media')->restrictOnDelete();
        });

        Schema::create('service_products', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('service_type_id');
            $table->string('name', 150);
            $table->string('name_ar', 150)->nullable();
            $table->text('description')->nullable();
            $table->text('description_ar')->nullable();
            $table->string('status', 20)->default('active')->index();
            $table->decimal('default_fee', 19, 4)->default(0);
            $table->unsignedBigInteger('currency_id')->nullable();
            $table->json('requirements')->nullable();
            $table->timestamps();
            $table->foreign('service_type_id')->references('id')->on('service_types')->restrictOnDelete();
            $table->foreign('currency_id')->references('id')->on('currencies')->restrictOnDelete();
        });

        Schema::create('service_orders', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('booking_id');
            $table->unsignedBigInteger('service_product_id');
            $table->unsignedBigInteger('supplier_id')->nullable();
            $table->string('status', 25)->default('requested')->index();
            $table->timestamp('due_at')->nullable();
            $table->string('external_reference', 120)->nullable();
            $table->timestamps();
            $table->foreign('booking_id')->references('id')->on('bookings')->restrictOnDelete();
            $table->foreign('service_product_id')->references('id')->on('service_products')->restrictOnDelete();
            $table->foreign('supplier_id')->references('id')->on('suppliers')->restrictOnDelete();
        });

        Schema::create('service_order_documents', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('service_order_id');
            $table->unsignedBigInteger('media_id');
            $table->string('document_type', 60)->nullable();
            $table->string('visibility', 20)->default('private');
            $table->timestamps();
            $table->foreign('service_order_id')->references('id')->on('service_orders')->restrictOnDelete();
            $table->foreign('media_id')->references('id')->on('media')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        foreach ([
            'service_order_documents', 'service_orders', 'service_products', 'hotel_confirmations',
            'hotel_offers', 'hotel_search_requests', 'flight_tickets', 'flight_segments', 'flight_offers',
            'flight_search_requests', 'supplier_requests', 'supplier_services', 'supplier_contacts', 'suppliers',
        ] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
