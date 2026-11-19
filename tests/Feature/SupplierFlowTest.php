<?php

namespace Tests\Feature;

use App\Models\Currency;
use App\Models\ServiceOrder;
use App\Models\ServiceProduct;
use App\Models\ServiceType;
use App\Models\Supplier;
use App\Models\SupplierRequest;
use Illuminate\Support\Str;
use Tests\TestCase;

final class SupplierFlowTest extends TestCase
{
    public function test_a_manual_supplier_request_is_persisted_with_a_redacted_payload(): void
    {
        $booking = $this->makeBooking();
        $supplier = $this->makeSupplier();

        $supplierRequest = SupplierRequest::create([
            'supplier_id' => $supplier->id,
            'booking_id' => $booking->id,
            'request_type' => 'ticket_issue',
            'status' => 'pending',
            'redacted_payload' => ['passenger' => 'Walk-in Traveler', 'itinerary_ref' => $booking->booking_no],
            'notes' => 'Awaiting manual supplier handling.',
        ]);

        $this->assertDatabaseHas('supplier_requests', [
            'id' => $supplierRequest->id,
            'supplier_id' => $supplier->id,
            'booking_id' => $booking->id,
            'status' => 'pending',
        ]);
        $this->assertTrue(Supplier::active()->whereKey($supplier->id)->exists());
        $this->assertTrue($supplier->requests()->whereKey($supplierRequest->id)->exists());
        $this->assertSame($booking->id, $supplierRequest->booking->id);
        $this->assertSame('Walk-in Traveler', $supplierRequest->redacted_payload['passenger']);
        $this->assertNull($supplierRequest->external_reference);
        $this->assertNull($supplierRequest->handled_by);
    }

    public function test_a_service_order_is_linked_to_its_booking_product_and_assigned_supplier(): void
    {
        $booking = $this->makeBooking();
        $supplier = $this->makeSupplier();
        $serviceType = ServiceType::create([
            'code' => 'VISA-'.Str::upper(Str::random(6)),
            'name' => 'Visa service',
            'requires_documents' => true,
            'default_workflow' => 'manual_review',
            'is_active' => true,
        ]);
        $product = ServiceProduct::create([
            'service_type_id' => $serviceType->id,
            'name' => 'Tourist visa',
            'status' => 'active',
            'default_fee' => '25.0000',
            'currency_id' => Currency::where('code', 'YER')->value('id'),
        ]);

        $order = ServiceOrder::create([
            'booking_id' => $booking->id,
            'service_product_id' => $product->id,
            'status' => 'requested',
            'due_at' => now()->addDays(7),
        ]);

        $order->update([
            'status' => 'submitted',
            'supplier_id' => $supplier->id,
            'external_reference' => 'SERVICE-REF-001',
        ]);

        $this->assertDatabaseHas('service_orders', [
            'id' => $order->id,
            'booking_id' => $booking->id,
            'service_product_id' => $product->id,
            'supplier_id' => $supplier->id,
            'status' => 'submitted',
            'external_reference' => 'SERVICE-REF-001',
        ]);
        $this->assertSame($booking->id, $order->booking->id);
        $this->assertSame($product->id, $order->product->id);
        $this->assertSame($supplier->id, $order->supplier->id);
        $this->assertTrue($supplier->serviceOrders()->whereKey($order->id)->exists());
    }

    private function makeSupplier(): Supplier
    {
        return Supplier::create([
            'name' => 'Manual Travel Supplier',
            'code' => 'SUP-'.Str::upper(Str::random(8)),
            'supplier_type' => 'other',
            'status' => 'active',
            'credentials_reference' => 'manual-desk-only',
        ]);
    }
}
