<?php

namespace App\Console\Commands;

use App\Domain\Inventory\SeatAllocator;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

final class ExpireHolds extends Command
{
    protected $signature = 'madar:expire-holds {--dry-run : Count expired holds without releasing them}';

    protected $description = 'Release timed seat holds and record inventory movements';

    public function handle(SeatAllocator $allocator): int
    {
        $keys = DB::table('seat_allocations')
            ->where('status', 'held')
            ->whereNotNull('expires_at')
            ->where('expires_at', '<=', now())
            ->select('departure_id', 'inventory_key')
            ->distinct()
            ->get();

        $total = 0;

        foreach ($keys as $key) {
            if ($this->option('dry-run')) {
                $total += DB::table('seat_allocations')
                    ->where('departure_id', $key->departure_id)
                    ->where('inventory_key', $key->inventory_key)
                    ->where('status', 'held')
                    ->whereNotNull('expires_at')
                    ->where('expires_at', '<=', now())
                    ->count();

                continue;
            }

            $total += DB::transaction(fn () => $allocator->expireHoldsForDeparture(
                (int) $key->departure_id,
                (string) $key->inventory_key
            ));
        }

        $this->info($this->option('dry-run')
            ? "Expired holds found: {$total}"
            : "Expired holds released: {$total}");

        return self::SUCCESS;
    }
}
