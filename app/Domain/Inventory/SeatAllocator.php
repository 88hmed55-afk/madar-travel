<?php

namespace App\Domain\Inventory;

use App\Exceptions\CapacityExceededException;
use App\Models\DepartureInventory;
use App\Models\InventoryMovement;
use App\Models\SeatAllocation;
use Illuminate\Support\Facades\DB;
use RuntimeException;

/**
 * All seat mutations happen here inside a row-locked database transaction.
 * No capacity decision is ever taken from a value submitted by the browser.
 */
final class SeatAllocator
{
    public function allocate(
        int $departureId,
        int $quantity,
        ?int $bookingId = null,
        string $status = 'held',
        ?string $idempotencyKey = null,
        string $inventoryKey = 'default',
        ?int $actorId = null
    ): SeatAllocation {
        if ($quantity < 1) {
            throw new RuntimeException('Quantity must be at least one.');
        }

        if (! in_array($status, ['held', 'confirmed'], true)) {
            throw new RuntimeException('Invalid allocation status.');
        }

        return DB::transaction(function () use ($departureId, $quantity, $bookingId, $status, $idempotencyKey, $inventoryKey, $actorId) {
            if ($idempotencyKey) {
                $duplicate = SeatAllocation::where('idempotency_key', $idempotencyKey)->lockForUpdate()->first();

                if ($duplicate) {
                    return $duplicate;
                }
            }

            $this->expireHoldsForDeparture($departureId, $inventoryKey, $actorId);

            $inventory = DepartureInventory::where('departure_id', $departureId)
                ->where('inventory_key', $inventoryKey)
                ->lockForUpdate()
                ->firstOrFail();

            $column = $status === 'held' ? 'held_count' : 'confirmed_count';
            $updated = DepartureInventory::where('id', $inventory->id)
                ->whereRaw('total_capacity - held_count - confirmed_count >= ?', [$quantity])
                ->increment($column, $quantity);

            if ($updated !== 1) {
                throw new CapacityExceededException($departureId, $quantity);
            }

            $inventory->increment('version');

            $allocation = SeatAllocation::create([
                'booking_id' => $bookingId,
                'departure_id' => $departureId,
                'inventory_key' => $inventoryKey,
                'quantity' => $quantity,
                'status' => $status,
                'expires_at' => $status === 'held'
                    ? now()->addMinutes((int) config('madar.hold_minutes', 30))
                    : null,
                'confirmed_at' => $status === 'confirmed' ? now() : null,
                'idempotency_key' => $idempotencyKey,
            ]);

            InventoryMovement::create([
                'departure_id' => $departureId,
                'allocation_id' => $allocation->id,
                'movement_type' => $status === 'held' ? 'hold' : 'confirm',
                'quantity' => $quantity,
                'actor_id' => $actorId ?? auth()->id(),
                'reason' => 'Seat '.$status.' for booking '.($bookingId ?? 'n/a'),
            ]);

            return $allocation;
        });
    }

    public function confirm(int $allocationId, ?int $actorId = null): SeatAllocation
    {
        return DB::transaction(function () use ($allocationId, $actorId) {
            $allocation = SeatAllocation::where('id', $allocationId)->lockForUpdate()->firstOrFail();

            if ($allocation->status === 'confirmed') {
                return $allocation;
            }

            if ($allocation->status !== 'held') {
                throw new RuntimeException('Only held allocations can be confirmed.');
            }

            $inventory = DepartureInventory::where('departure_id', $allocation->departure_id)
                ->where('inventory_key', $allocation->inventory_key)
                ->lockForUpdate()
                ->firstOrFail();

            $updated = DepartureInventory::where('id', $inventory->id)
                ->where('held_count', '>=', $allocation->quantity)
                ->decrement('held_count', $allocation->quantity);

            if ($updated !== 1) {
                throw new RuntimeException('Inventory counter inconsistency detected.');
            }

            DepartureInventory::where('id', $inventory->id)->increment('confirmed_count', $allocation->quantity);
            $inventory->increment('version');

            $allocation->update(['status' => 'confirmed', 'confirmed_at' => now(), 'expires_at' => null]);

            InventoryMovement::create([
                'departure_id' => $allocation->departure_id,
                'allocation_id' => $allocation->id,
                'movement_type' => 'confirm_from_hold',
                'quantity' => $allocation->quantity,
                'actor_id' => $actorId ?? auth()->id(),
                'reason' => 'Hold converted to confirmed seats',
            ]);

            return $allocation->refresh();
        });
    }

    public function release(int $allocationId, string $reason = 'Released', ?int $actorId = null): SeatAllocation
    {
        return DB::transaction(function () use ($allocationId, $reason, $actorId) {
            $allocation = SeatAllocation::where('id', $allocationId)->lockForUpdate()->firstOrFail();

            if ($allocation->status === 'released') {
                return $allocation;
            }

            $column = $allocation->status === 'held' ? 'held_count' : 'confirmed_count';
            $inventory = DepartureInventory::where('departure_id', $allocation->departure_id)
                ->where('inventory_key', $allocation->inventory_key)
                ->lockForUpdate()
                ->firstOrFail();

            $updated = DepartureInventory::where('id', $inventory->id)
                ->where($column, '>=', $allocation->quantity)
                ->decrement($column, $allocation->quantity);

            if ($updated !== 1) {
                throw new RuntimeException('Inventory counter inconsistency detected.');
            }

            $inventory->increment('version');
            $allocation->update(['status' => 'released', 'expires_at' => null]);

            InventoryMovement::create([
                'departure_id' => $allocation->departure_id,
                'allocation_id' => $allocation->id,
                'movement_type' => 'release',
                'quantity' => -$allocation->quantity,
                'actor_id' => $actorId ?? auth()->id(),
                'reason' => $reason,
            ]);

            return $allocation->refresh();
        });
    }

    public function expireHoldsForDeparture(int $departureId, string $inventoryKey = 'default', ?int $actorId = null): int
    {
        $expired = SeatAllocation::where('departure_id', $departureId)
            ->where('inventory_key', $inventoryKey)
            ->where('status', 'held')
            ->whereNotNull('expires_at')
            ->where('expires_at', '<=', now())
            ->lockForUpdate()
            ->get();

        foreach ($expired as $allocation) {
            $inventory = DepartureInventory::where('departure_id', $departureId)
                ->where('inventory_key', $inventoryKey)
                ->lockForUpdate()
                ->firstOrFail();

            if (DepartureInventory::where('id', $inventory->id)
                ->where('held_count', '>=', $allocation->quantity)
                ->decrement('held_count', $allocation->quantity) === 1) {
                $inventory->increment('version');
                $allocation->update(['status' => 'expired']);
                InventoryMovement::create([
                    'departure_id' => $departureId,
                    'allocation_id' => $allocation->id,
                    'movement_type' => 'expire',
                    'quantity' => -$allocation->quantity,
                    'actor_id' => $actorId,
                    'reason' => 'Automatic expiry of timed hold',
                ]);
            }
        }

        return $expired->count();
    }

    public static function available(int $departureId, string $inventoryKey = 'default'): int
    {
        $inventory = DepartureInventory::where('departure_id', $departureId)
            ->where('inventory_key', $inventoryKey)
            ->first();

        if (! $inventory) {
            return 0;
        }

        return max(0, $inventory->total_capacity - $inventory->held_count - $inventory->confirmed_count);
    }
}
