<?php

namespace App\Http\Controllers\Admin;

use App\Domain\Inventory\SeatAllocator;
use App\Models\Departure;
use App\Models\DepartureInventory;
use App\Models\DeparturePrice;
use Illuminate\Http\Request;

final class DepartureAdminController extends CrudController
{
    protected string $modelClass = Departure::class;
    protected string $route = 'admin.departures';
    protected string $title = 'Departures & inventory';
    protected string $permission = 'manage.bookings';
    protected array $filters = ['status' => ['scheduled' => 'Scheduled', 'open' => 'Open', 'closed' => 'Closed', 'archived' => 'Archived']];
    protected array $columns = ['id' => 'ID', 'code' => 'Code', 'package_id' => 'Package', 'starts_at' => 'Starts', 'status' => 'Status', 'sale_open' => 'Sale'];
    protected array $rules = [
        'package_id' => 'required|integer|exists:travel_packages,id',
        'branch_id' => 'nullable|integer|exists:branches,id',
        'code' => 'required|string|max:40|unique:departures,code',
        'starts_at' => 'required|date',
        'ends_at' => 'nullable|date|after_or_equal:starts_at',
        'timezone' => 'required|string|max:64',
        'sales_cutoff_at' => 'nullable|date',
        'status' => 'required|in:scheduled,open,closed,archived',
        'sale_open' => 'boolean',
        'total_capacity' => 'required|integer|min:1|max:10000',
        'price' => 'required|numeric|min:0',
        'currency_id' => 'required|integer|exists:currencies,id',
    ];
    protected array $virtualFields = ['total_capacity', 'price', 'currency_id'];
    protected bool $allowDelete = false;

    protected function afterSave($record, array $data, bool $created): void
    {
        DepartureInventory::updateOrCreate(
            ['departure_id' => $record->id, 'inventory_key' => 'default'],
            ['total_capacity' => (int) $data['total_capacity']]
        );

        DeparturePrice::updateOrCreate(
            ['departure_id' => $record->id, 'currency_id' => $data['currency_id'], 'passenger_type' => 'adult'],
            ['price' => $data['price'], 'is_active' => true]
        );
    }

    public function availability(Departure $departure): \Illuminate\Http\JsonResponse
    {
        abort_unless(auth()->user()?->can('manage.bookings'), 403);

        return response()->json([
            'total' => $departure->inventory?->total_capacity ?? 0,
            'held' => $departure->inventory?->held_count ?? 0,
            'confirmed' => $departure->inventory?->confirmed_count ?? 0,
            'available' => SeatAllocator::available($departure->id),
        ]);
    }
}
