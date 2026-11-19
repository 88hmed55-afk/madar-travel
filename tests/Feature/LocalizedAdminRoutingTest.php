<?php

namespace Tests\Feature;

use App\Models\ServiceOrder;
use App\Models\ServiceProduct;
use App\Models\ServiceType;
use App\Models\Supplier;
use App\Models\SupplierRequest;
use App\Models\User;
use Tests\TestCase;

final class LocalizedAdminRoutingTest extends TestCase
{
    private function admin(): User
    {
        return $this->makeUser([], ['Super Admin']);
    }

    private function actingAsVerifiedAdmin(User $admin): self
    {
        return $this->actingAs($admin, 'web')->withSession([
            'madar.2fa_verified_at' => now()->timestamp,
        ]);
    }

    private function supplier(): Supplier
    {
        return Supplier::create([
            'name' => 'Original Supplier',
            'code' => 'SUP-'.strtoupper(bin2hex(random_bytes(4))),
            'supplier_type' => 'hotel',
            'status' => 'active',
        ]);
    }

    public function test_localized_service_order_update_receives_the_bound_model(): void
    {
        $product = ServiceProduct::create([
            'service_type_id' => ServiceType::where('code', 'visa')->value('id'),
            'name' => 'Visa service',
            'status' => 'active',
        ]);
        $order = ServiceOrder::create([
            'booking_id' => $this->makeBooking()->id,
            'service_product_id' => $product->id,
            'status' => 'requested',
        ]);

        $this->actingAsVerifiedAdmin($this->admin())
            ->post($this->localRoute('admin.services.update', ['order' => $order]), [
                'status' => 'in_progress',
            ])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('service_orders', [
            'id' => $order->id,
            'status' => 'in_progress',
        ]);
    }

    public function test_localized_supplier_request_update_receives_the_bound_model(): void
    {
        $supplierRequest = SupplierRequest::create([
            'supplier_id' => $this->supplier()->id,
            'booking_id' => $this->makeBooking()->id,
            'request_type' => 'hotel',
            'status' => 'pending',
        ]);

        $this->actingAsVerifiedAdmin($this->admin())
            ->post($this->localRoute('admin.supplier-requests.update', ['supplierRequest' => $supplierRequest]), [
                'status' => 'sent',
                'external_reference' => 'REF-LOCAL-1',
            ])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('supplier_requests', [
            'id' => $supplierRequest->id,
            'status' => 'sent',
            'external_reference' => 'REF-LOCAL-1',
        ]);
    }

    public function test_localized_crud_update_receives_the_record_identifier(): void
    {
        $supplier = $this->supplier();

        $this->actingAsVerifiedAdmin($this->admin())
            ->put($this->localRoute('admin.suppliers.update', ['supplier' => $supplier]), [
                'name' => 'Updated Supplier',
                'code' => $supplier->code,
                'supplier_type' => 'airline',
                'status' => 'active',
            ])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('suppliers', [
            'id' => $supplier->id,
            'name' => 'Updated Supplier',
            'supplier_type' => 'airline',
        ]);
    }
}
