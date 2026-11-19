<?php

namespace Tests\Feature;

use App\Domain\Inventory\SeatAllocator;
use App\Exceptions\CapacityExceededException;
use App\Models\DepartureInventory;
use App\Models\InventoryMovement;
use App\Models\SeatAllocation;
use Tests\TestCase;

final class InventoryTest extends TestCase
{
    public function test_hold_takes_capacity_and_overbooking_is_refused(): void
    {
        $departure = $this->makeDeparture(3);
        $booking = $this->makeBooking();
        $seats = app(SeatAllocator::class);

        $hold = $seats->allocate($departure->id, 2, $booking->id);

        $this->assertSame('held', $hold->status);
        $this->assertSame(2, $this->inventory($departure->id)->held_count);
        $this->assertSame(1, SeatAllocator::available($departure->id));

        try {
            $seats->allocate($departure->id, 2, $booking->id);
            $this->fail('Overbooking must raise CapacityExceededException.');
        } catch (CapacityExceededException $exception) {
            $this->assertSame($departure->id, $exception->departureId);
        }

        $this->assertSame(2, $this->inventory($departure->id)->held_count);
        $this->assertSame(1, SeatAllocation::count());
    }

    public function test_confirm_converts_a_hold_into_confirmed_seats(): void
    {
        $departure = $this->makeDeparture(5);
        $seats = app(SeatAllocator::class);
        $hold = $seats->allocate($departure->id, 3, $this->makeBooking()->id);

        $confirmed = $seats->confirm($hold->id);

        $this->assertSame('confirmed', $confirmed->status);
        $this->assertNotNull($confirmed->confirmed_at);
        $this->assertNull($confirmed->expires_at);
        $this->assertSame(0, $this->inventory($departure->id)->held_count);
        $this->assertSame(3, $this->inventory($departure->id)->confirmed_count);
        $this->assertSame(2, SeatAllocator::available($departure->id));
        $this->assertSame(1, InventoryMovement::where('movement_type', 'confirm_from_hold')->count());
    }

    public function test_release_restores_capacity(): void
    {
        $departure = $this->makeDeparture(5);
        $seats = app(SeatAllocator::class);
        $hold = $seats->allocate($departure->id, 4);

        $released = $seats->release($hold->id, 'Customer changed plans');

        $this->assertSame('released', $released->status);
        $this->assertSame(0, $this->inventory($departure->id)->held_count);
        $this->assertSame(5, SeatAllocator::available($departure->id));
        $this->assertDatabaseHas('inventory_movements', [
            'allocation_id' => $hold->id,
            'movement_type' => 'release',
            'quantity' => -4,
        ]);
    }

    public function test_expired_holds_are_released_and_capacity_is_restored(): void
    {
        $departure = $this->makeDeparture(4);
        $seats = app(SeatAllocator::class);
        $hold = $seats->allocate($departure->id, 2);

        SeatAllocation::whereKey($hold->id)->update(['expires_at' => now()->subMinute()]);

        $expired = $seats->expireHoldsForDeparture($departure->id);

        $this->assertSame(1, $expired);
        $this->assertSame('expired', $hold->fresh()->status);
        $this->assertSame(0, $this->inventory($departure->id)->held_count);
        $this->assertSame(4, SeatAllocator::available($departure->id));
        $this->assertSame(1, InventoryMovement::where('movement_type', 'expire')->count());
    }

    public function test_duplicate_idempotency_key_returns_the_same_allocation(): void
    {
        $departure = $this->makeDeparture(5);
        $seats = app(SeatAllocator::class);
        $key = 'seat-allocation-key-01';

        $first = $seats->allocate($departure->id, 2, idempotencyKey: $key);
        $second = $seats->allocate($departure->id, 2, idempotencyKey: $key);

        $this->assertSame($first->id, $second->id);
        $this->assertSame(1, SeatAllocation::where('idempotency_key', $key)->count());
        $this->assertSame(2, $this->inventory($departure->id)->held_count);
    }

    private function inventory(int $departureId): DepartureInventory
    {
        return DepartureInventory::where('departure_id', $departureId)->firstOrFail();
    }
}
